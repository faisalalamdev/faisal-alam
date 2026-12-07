<?php

use Database\Seeders\Content\ProjectSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Add the 25 Laravel portfolio projects. Existing projects keep their current content.
     */
    public function up(): void
    {
        (new ProjectSeeder)->insertMissing();
    }

    /**
     * Nothing to undo: projects can be removed from the admin panel.
     */
    public function down(): void
    {
        //
    }
};
