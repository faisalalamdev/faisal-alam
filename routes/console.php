<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('media:webp', function (\App\Services\MediaUploader $uploader) {
    $converted = 0;

    $convert = function (?string $path) use ($uploader, &$converted): ?string {
        $new = $uploader->convertExisting($path);
        if ($new) {
            $converted++;
            $this->line("  {$path} → {$new}");
        }

        return $new;
    };

    foreach ([\App\Models\Project::class, \App\Models\Post::class] as $model) {
        $model::query()->whereNotNull('image')->get(['id', 'image'])->each(function ($row) use ($convert, $model) {
            if ($new = $convert($row->image)) {
                $model::query()->whereKey($row->id)->update(['image' => $new]);
            }
        });
    }

    \App\Models\Admin::query()->whereNotNull('avatar')->get(['id', 'avatar'])->each(function ($admin) use ($convert) {
        if ($new = $convert($admin->avatar)) {
            \App\Models\Admin::query()->whereKey($admin->id)->update(['avatar' => $new]);
        }
    });

    $settings = [];
    foreach (['logoLight', 'logoDark'] as $key) {
        if ($new = $convert(\App\Models\Setting::get($key) ?: null)) {
            $settings[$key] = $new;
        }
    }
    if ($settings) {
        \App\Models\Setting::putMany($settings);
    }

    $this->info("Converted {$converted} image(s) to WebP.");
})->purpose('Convert stored JPG/PNG images to WebP and update their database references');
