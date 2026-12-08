<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fixed-price service packages shown on the pricing page. Prices are whole Bangladeshi Taka.
     */
    public function up(): void
    {
        Schema::create('pricing_plans', function (Blueprint $table) {
            $table->id();
            $table->string('category', 50)->index();
            $table->string('type', 30);
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->text('description');
            $table->unsignedInteger('price');
            $table->string('price_note', 100)->nullable();
            $table->string('delivery_time', 60)->nullable();
            $table->string('support_period', 60)->nullable();
            $table->json('features')->nullable();
            $table->json('deliverables')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['visible', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_plans');
    }
};
