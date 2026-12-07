<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Stores admin uploads under public/uploads so they work without storage:link.
 *
 * JPG, PNG and WebP images are converted to WebP (quality 80, transparency kept), limited to
 * MAX_WIDTH and given a THUMB_WIDTH copy ("name-640w.webp") that cards load through srcset.
 * If the server cannot convert an image (no WebP support in GD, too large for memory, broken
 * file) the original upload is stored instead, so uploads never fail because of the conversion.
 */
class MediaUploader
{
    public const WEBP_QUALITY = 80;

    public const MAX_WIDTH = 1920;

    public const THUMB_WIDTH = 640;

    /** Formats converted to WebP. GIF (may be animated), ICO and SVG are stored unchanged. */
    private const CONVERTIBLE = ['image/jpeg', 'image/png', 'image/webp'];

    public const IMAGE_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    public const ICON_TYPES = self::IMAGE_TYPES + [
        'image/x-icon' => 'ico',
        'image/vnd.microsoft.icon' => 'ico',
    ];

    /**
     * Resolve an image field sent by the admin panel.
     *
     * The value can be a base64 data URL (new upload), the current path (unchanged)
     * or empty (image removed). Returns the path to store, relative to public/.
     *
     * @param  array<string, string>  $types
     */
    public function image(?string $value, ?string $current, string $folder, string $field = 'image', int $maxBytes = 8 * 1024 * 1024, array $types = self::IMAGE_TYPES, bool $webp = true): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            $this->delete($current);

            return null;
        }

        if (str_starts_with($value, 'data:')) {
            $path = $this->storeDataUrl($value, $folder, $field, $maxBytes, $types, $webp);
            $this->delete($current);

            return $path;
        }

        $relative = $this->relativePath($value);

        if ($relative !== null && ($relative === $current || $this->isKnownPublicFile($relative))) {
            return $relative;
        }

        throw ValidationException::withMessages([$field => 'The selected image is not valid. Please upload it again.']);
    }

    /**
     * Store an uploaded file (e.g. a PDF) and return its public path.
     */
    public function file(UploadedFile $file, string $folder, ?string $name = null): string
    {
        $directory = public_path('uploads/'.$folder);
        File::ensureDirectoryExists($directory);

        $name = $name ?: Str::uuid().'.'.$file->guessExtension();
        $file->move($directory, $name);

        return 'uploads/'.$folder.'/'.$name;
    }

    /**
     * Delete a previously uploaded file. Built-in theme assets are never touched.
     */
    public function delete(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/') || str_contains($path, '..')) {
            return;
        }

        File::delete(array_filter([public_path($path), ($thumb = self::thumbPath($path)) ? public_path($thumb) : null]));
    }

    /**
     * Path of the small copy of a WebP image ("x.webp" → "x-640w.webp"), or null for other formats.
     */
    public static function thumbPath(?string $path): ?string
    {
        return $path && str_ends_with(strtolower($path), '.webp') && ! str_ends_with($path, '-'.self::THUMB_WIDTH.'w.webp')
            ? substr($path, 0, -5).'-'.self::THUMB_WIDTH.'w.webp'
            : null;
    }

    /**
     * src / srcset / sizes attributes for an image, so small screens and cards download the
     * small copy when there is one. $sizes describes the rendered width (HTML "sizes").
     */
    public static function responsiveAttributes(string $path, string $sizes): string
    {
        static $widths = [];

        $src = 'src="'.e(asset($path)).'"';
        $thumb = self::thumbPath($path);

        if (! $thumb || ! is_file(public_path($thumb))) {
            return $src;
        }

        $widths[$path] ??= (@getimagesize(public_path($path))[0] ?? 0);

        if ($widths[$path] <= self::THUMB_WIDTH) {
            return $src;
        }

        return $src.' srcset="'.e(asset($thumb)).' '.self::THUMB_WIDTH.'w, '.e(asset($path)).' '.$widths[$path].'w" sizes="'.e($sizes).'"';
    }

    /**
     * Convert an existing JPG/PNG image (under uploads/ or assets/) to WebP and return the new path.
     * Also creates the missing small copy of an existing WebP image. Returns null when nothing changed.
     * The original upload is deleted after a successful conversion; theme assets are left alone.
     */
    public function convertExisting(?string $path): ?string
    {
        if (! $path || str_contains($path, '..') || ! (str_starts_with($path, 'uploads/') || str_starts_with($path, 'assets/'))) {
            return null;
        }

        $file = public_path($path);
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return null;
        }

        $webpPath = substr($path, 0, -strlen($extension) - 1).'.webp';

        // Already converted (e.g. WebP versions shipped with the theme): just point at it.
        if ($extension !== 'webp' && is_file(public_path($webpPath))) {
            if (str_starts_with($path, 'uploads/')) {
                File::delete($file);
            }

            return $webpPath;
        }

        if (! is_file($file)) {
            return null;
        }

        if ($extension === 'webp') {
            $thumb = self::thumbPath($path);
            if ($thumb && ! is_file(public_path($thumb))) {
                $this->writeWebp((string) file_get_contents($file), dirname($file), pathinfo($path, PATHINFO_FILENAME), thumbOnly: true);
            }

            return null;
        }

        $name = pathinfo($path, PATHINFO_FILENAME);

        if (! $this->writeWebp((string) file_get_contents($file), dirname($file), $name)) {
            return null;
        }

        if (str_starts_with($path, 'uploads/')) {
            File::delete($file);
        }

        return $webpPath;
    }

    /**
     * Decode, validate and write a base64 data URL.
     *
     * @param  array<string, string>  $types
     */
    private function storeDataUrl(string $value, string $folder, string $field, int $maxBytes, array $types, bool $webp = true): string
    {
        if (! preg_match('#^data:([\w/+.-]+);base64,(.+)$#s', $value, $match)) {
            throw ValidationException::withMessages([$field => 'The uploaded image could not be read.']);
        }

        $binary = base64_decode($match[2], true);

        if ($binary === false || $binary === '') {
            throw ValidationException::withMessages([$field => 'The uploaded image could not be read.']);
        }

        if (strlen($binary) > $maxBytes) {
            throw ValidationException::withMessages([$field => 'The image is too large (max '.round($maxBytes / 1048576, 1).' MB).']);
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($binary) ?: '';

        if (! isset($types[$mime])) {
            throw ValidationException::withMessages([$field => 'Please upload a JPG, PNG, WebP or GIF image.']);
        }

        $directory = public_path('uploads/'.$folder);
        File::ensureDirectoryExists($directory);

        $name = (string) Str::uuid();

        if ($webp && in_array($mime, self::CONVERTIBLE, true) && $this->writeWebp($binary, $directory, $name)) {
            return 'uploads/'.$folder.'/'.$name.'.webp';
        }

        File::put($directory.'/'.$name.'.'.$types[$mime], $binary);

        return 'uploads/'.$folder.'/'.$name.'.'.$types[$mime];
    }

    /**
     * Write "<name>.webp" (max MAX_WIDTH wide) and "<name>-640w.webp" into $directory.
     * Returns false, writing nothing, when the image cannot be converted.
     */
    private function writeWebp(string $binary, string $directory, string $name, bool $thumbOnly = false): bool
    {
        if (! function_exists('imagewebp') || ! (imagetypes() & IMG_WEBP)) {
            return false;
        }

        $info = @getimagesizefromstring($binary);

        if (! $info || $info[0] < 1 || $info[1] < 1 || ! $this->fitsInMemory($info[0] * $info[1])) {
            return false;
        }

        $source = @imagecreatefromstring($binary);

        if ($source === false) {
            return false;
        }

        $source = $this->applyExifOrientation($source, $binary, $info[2] ?? 0);
        imagepalettetotruecolor($source);
        imagealphablending($source, false);
        imagesavealpha($source, true);

        $main = $this->resize($source, self::MAX_WIDTH);
        $ok = $thumbOnly || @imagewebp($main, $directory.'/'.$name.'.webp', self::WEBP_QUALITY);

        if ($ok && imagesx($main) > self::THUMB_WIDTH) {
            @imagewebp($this->resize($main, self::THUMB_WIDTH), $directory.'/'.$name.'-'.self::THUMB_WIDTH.'w.webp', self::WEBP_QUALITY);
        }

        return $ok && ($thumbOnly || is_file($directory.'/'.$name.'.webp'));
    }

    private function resize(\GdImage $image, int $maxWidth): \GdImage
    {
        $width = imagesx($image);

        if ($width <= $maxWidth) {
            return $image;
        }

        $height = max(1, (int) round(imagesy($image) * $maxWidth / $width));
        $resized = imagecreatetruecolor($maxWidth, $height);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagefill($resized, 0, 0, imagecolorallocatealpha($resized, 0, 0, 0, 127));
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $maxWidth, $height, $width, imagesy($image));

        return $resized;
    }

    /**
     * Photos from phones store their rotation in EXIF; apply it so the WebP is upright.
     */
    private function applyExifOrientation(\GdImage $image, string $binary, int $type): \GdImage
    {
        if ($type !== IMAGETYPE_JPEG || ! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data('data://image/jpeg;base64,'.base64_encode($binary));
        $rotated = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        return $rotated ?: $image;
    }

    /**
     * GD needs about 5 bytes per pixel, twice while resizing. Skip the conversion instead of
     * running out of memory on a huge image.
     */
    private function fitsInMemory(int $pixels): bool
    {
        $limit = (string) ini_get('memory_limit');

        if ($limit === '' || $limit === '-1') {
            return true;
        }

        $bytes = (int) $limit * match (strtolower(substr($limit, -1))) {
            'g' => 1024 ** 3,
            'm' => 1024 ** 2,
            'k' => 1024,
            default => 1,
        };

        return $pixels * 10 < $bytes - memory_get_usage(true);
    }

    /**
     * Turn an absolute site URL or a relative path into a path relative to public/.
     */
    private function relativePath(string $value): ?string
    {
        $base = rtrim(url('/'), '/').'/';

        if (str_starts_with($value, $base)) {
            $value = substr($value, strlen($base));
        } elseif (preg_match('#^(https?:)?//#i', $value)) {
            return null;
        }

        $value = ltrim($value, '/');

        return str_contains($value, '..') ? null : $value;
    }

    /**
     * Only files that already exist in the theme or uploads folders may be referenced.
     */
    private function isKnownPublicFile(string $path): bool
    {
        return (str_starts_with($path, 'uploads/') || str_starts_with($path, 'assets/'))
            && File::isFile(public_path($path));
    }
}
