<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Visits (one per browsing session) and the pages viewed in each.
     */
    public function up(): void
    {
        Schema::create('analytics_visits', function (Blueprint $table) {
            $table->id();
            $table->char('session_key', 64)->index();
            $table->char('visitor_key', 64)->index();
            $table->string('entry_path', 255);
            $table->string('referrer_host', 190)->nullable()->index();
            $table->string('browser', 40)->default('Unknown');
            $table->string('os', 40)->default('Unknown');
            $table->string('device', 20)->default('Desktop');
            $table->char('country', 2)->nullable();
            $table->unsignedInteger('page_views')->default(0);
            $table->timestamp('started_at')->index();
            $table->timestamp('last_seen_at');
        });

        Schema::create('analytics_page_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained('analytics_visits')->cascadeOnDelete();
            $table->string('path', 255)->index();
            $table->timestamp('created_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_page_views');
        Schema::dropIfExists('analytics_visits');
    }
};
