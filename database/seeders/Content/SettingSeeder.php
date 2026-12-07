<?php

namespace Database\Seeders\Content;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Store the default site settings (existing values are kept).
     */
    public function run(): void
    {
        $missing = array_diff_key(Setting::DEFAULTS, Setting::query()->pluck('value', 'key')->all());

        Setting::putMany($missing);
    }
}
