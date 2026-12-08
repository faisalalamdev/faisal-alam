<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\Admin\AdminSeeder;
use Database\Seeders\Content\BlogArticleSeeder;
use Database\Seeders\Content\ExperienceSeeder;
use Database\Seeders\Content\PostSeeder;
use Database\Seeders\Content\PricingPlanSeeder;
use Database\Seeders\Content\ProjectSeeder;
use Database\Seeders\Content\ServiceSeeder;
use Database\Seeders\Content\SettingSeeder;
use Database\Seeders\Content\SkillSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            AdminSeeder::class,
            SettingSeeder::class,
            ProjectSeeder::class,
            PostSeeder::class,
            BlogArticleSeeder::class,
            ServiceSeeder::class,
            PricingPlanSeeder::class,
            SkillSeeder::class,
            ExperienceSeeder::class,
        ]);
    }
}
