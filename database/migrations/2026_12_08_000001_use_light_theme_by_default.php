<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The website now opens in the light theme by default.
     */
    public function up(): void
    {
        DB::table('settings')->updateOrInsert(['key' => 'defaultTheme'], ['value' => 'light', 'updated_at' => now()]);
        Cache::forget('site_settings');
    }

    public function down(): void
    {
        DB::table('settings')->where('key', 'defaultTheme')->update(['value' => 'dark', 'updated_at' => now()]);
        Cache::forget('site_settings');
    }
};
