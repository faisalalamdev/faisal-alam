<?php

namespace Database\Seeders\Admin;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Admin::query()->where('email', 'admin@admin.com')->exists()) {
            return;
        }

        $admin = new Admin();
        $admin->name = 'Super Admin';
        $admin->email = 'admin@admin.com';
        $admin->password = bcrypt('admin@123##');
        $admin->title = 'Full Stack Web Developer';
        $admin->save();
    }
}
