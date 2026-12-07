<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Stores admin uploads under public/uploads so they work without storage:link.
 */
class MediaUploader
{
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
    public function image(?string $value, ?string $current, string $folder, string $field = 'image', int $maxBytes = 8 * 1024 * 1024, array $types = self::IMAGE_TYPES): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            $this->delete($current);

            return null;
        }

        if (str_starts_with($value, 'data:')) {
            $path = $this->storeDataUrl($value, $folder, $field, $maxBytes, $types);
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

        File::delete(public_path($path));
    }

    /**
     * Decode, validate and write a base64 data URL.
     *
     * @param  array<string, string>  $types
     */
    private function storeDataUrl(string $value, string $folder, string $field, int $maxBytes, array $types): string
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

        $name = Str::uuid().'.'.$types[$mime];
        File::put($directory.'/'.$name, $binary);

        return 'uploads/'.$folder.'/'.$name;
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
