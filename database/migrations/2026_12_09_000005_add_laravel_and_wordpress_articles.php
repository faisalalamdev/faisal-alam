<?php

use Database\Seeders\Content\BlogArticleSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Publish the Laravel and WordPress articles. Existing posts keep their current content.
     */
    public function up(): void
    {
        (new BlogArticleSeeder)->insertMissing();
    }

    /**
     * Nothing to undo: posts can be removed from the admin panel.
     */
    public function down(): void
    {
        //
    }
};
