<?php

namespace Database\Seeders\Content;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Seed the proficiency bars shown on the About page.
     */
    public function run(): void
    {
        $skills = [
            ['name' => 'PHP & Laravel MVC', 'category' => 'Backend', 'level' => 90],
            ['name' => 'WordPress & WooCommerce', 'category' => 'CMS', 'level' => 90],
            ['name' => 'HTML5, CSS3, Tailwind, Bootstrap', 'category' => 'Frontend', 'level' => 90],
            ['name' => 'MySQL', 'category' => 'Database', 'level' => 85],
            ['name' => 'API & Payment Integration', 'category' => 'Integration', 'level' => 85],
            ['name' => 'jQuery & JavaScript', 'category' => 'Frontend', 'level' => 70],
        ];

        foreach ($skills as $skill) {
            Skill::query()->updateOrCreate(['name' => $skill['name']], $skill);
        }
    }
}
