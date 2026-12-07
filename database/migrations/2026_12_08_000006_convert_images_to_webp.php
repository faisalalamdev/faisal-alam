<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;

return new class extends Migration
{
    /**
     * Convert the images already stored (projects, blog posts, logos, avatars) to WebP and
     * point the database at the new files. Safe to run again: `php artisan media:webp`.
     */
    public function up(): void
    {
        Artisan::call('media:webp');
    }

    public function down(): void
    {
        //
    }
};
