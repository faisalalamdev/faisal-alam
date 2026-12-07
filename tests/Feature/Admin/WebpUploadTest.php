<?php

use App\Models\Admin;
use App\Models\Project;
use App\Models\Setting;
use App\Services\MediaUploader;
use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->seed();
    $this->admin = Admin::query()->where('email', 'admin@admin.com')->firstOrFail();
    $this->created = [];
});

afterEach(function () {
    foreach ($this->created as $path) {
        File::delete(public_path($path));
    }
});

function imageDataUrl(string $type, int $width, int $height, bool $transparent = false): string
{
    $image = imagecreatetruecolor($width, $height);
    imagealphablending($image, false);
    imagesavealpha($image, true);
    imagefill($image, 0, 0, $transparent ? imagecolorallocatealpha($image, 0, 0, 0, 127) : imagecolorallocate($image, 90, 120, 240));
    imagefilledrectangle($image, 10, 10, (int) ($width / 2), (int) ($height / 2), imagecolorallocate($image, 255, 120, 80));

    ob_start();
    $type === 'png' ? imagepng($image) : imagejpeg($image, null, 90);

    return 'data:image/'.($type === 'png' ? 'png' : 'jpeg').';base64,'.base64_encode((string) ob_get_clean());
}

it('converts an uploaded JPG to WebP with a small copy and serves it with srcset', function () {
    $this->actingAs($this->admin, 'admin')->postJson('/admin/projects', [
        'title' => 'WebP Demo', 'category' => 'Laravel', 'url' => 'https://example.com',
        'summary' => 'Checks the image conversion.', 'image' => imageDataUrl('jpg', 1200, 2400),
    ])->assertCreated();

    $project = Project::query()->where('slug', 'webp-demo')->firstOrFail();
    $this->created = [$project->image, MediaUploader::thumbPath($project->image)];

    expect($project->image)->toStartWith('uploads/projects/')->toEndWith('.webp')
        ->and(getimagesize(public_path($project->image))['mime'])->toBe('image/webp')
        ->and(getimagesize(public_path($project->image))[0])->toBe(1200)
        ->and(getimagesize(public_path(MediaUploader::thumbPath($project->image)))[0])->toBe(MediaUploader::THUMB_WIDTH);

    $this->get('/projects')->assertOk()->assertSee(basename(MediaUploader::thumbPath($project->image)).' 640w', false);

    $this->actingAs($this->admin, 'admin')->deleteJson("/admin/projects/{$project->id}")->assertOk();

    expect(File::exists(public_path($project->image)))->toBeFalse()
        ->and(File::exists(public_path(MediaUploader::thumbPath($project->image))))->toBeFalse();
});

it('keeps PNG transparency when converting a logo', function () {
    $this->actingAs($this->admin, 'admin')
        ->postJson('/admin/settings/branding/logoLight', ['image' => imageDataUrl('png', 400, 120, transparent: true)])
        ->assertOk();

    $path = Setting::get('logoLight');
    $this->created = [$path, MediaUploader::thumbPath($path)];

    expect($path)->toEndWith('.webp');

    $image = imagecreatefromwebp(public_path($path));
    expect(imagecolorat($image, 399, 119) >> 24 & 0x7F)->toBe(127);
});

it('keeps the favicon in its original format', function () {
    $this->actingAs($this->admin, 'admin')
        ->postJson('/admin/settings/branding/favicon', ['image' => imageDataUrl('png', 64, 64)])
        ->assertOk();

    $this->created = [Setting::get('favicon')];

    expect(Setting::get('favicon'))->toEndWith('.png');
});

it('converts images stored before the upgrade and updates the database', function () {
    File::ensureDirectoryExists(public_path('uploads/projects'));
    $old = 'uploads/projects/old-upload-test.jpg';
    File::put(public_path($old), base64_decode(explode(',', imageDataUrl('jpg', 900, 900))[1]));

    $project = Project::query()->where('slug', 'euro-link')->firstOrFail();
    $project->update(['image' => $old]);

    $this->artisan('media:webp')->assertSuccessful();

    $new = $project->fresh()->image;
    $this->created = [$new, MediaUploader::thumbPath($new), $old];

    expect($new)->toBe('uploads/projects/old-upload-test.webp')
        ->and(File::exists(public_path($new)))->toBeTrue()
        ->and(File::exists(public_path($old)))->toBeFalse();
});
