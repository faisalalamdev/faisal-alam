<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Composite indexes matching the public queries:
     * visible projects in order, published posts newest first, experience by type in order,
     * and the analytics lookup of the current visit (session + last activity).
     */
    private const INDEXES = [
        'projects' => ['projects_visible_sort_order_index' => ['visible', 'sort_order']],
        'posts' => ['posts_status_published_at_index' => ['status', 'published_at']],
        'experiences' => ['experiences_type_sort_order_index' => ['type', 'sort_order']],
        'analytics_visits' => ['analytics_visits_session_key_last_seen_at_index' => ['session_key', 'last_seen_at']],
    ];

    public function up(): void
    {
        foreach (self::INDEXES as $table => $indexes) {
            foreach ($indexes as $name => $columns) {
                if (Schema::hasTable($table) && ! Schema::hasIndex($table, $name)) {
                    Schema::table($table, fn (Blueprint $t) => $t->index($columns, $name));
                }
            }
        }
    }

    public function down(): void
    {
        foreach (self::INDEXES as $table => $indexes) {
            foreach ($indexes as $name => $columns) {
                if (Schema::hasTable($table) && Schema::hasIndex($table, $name)) {
                    Schema::table($table, fn (Blueprint $t) => $t->dropIndex($name));
                }
            }
        }
    }
};
