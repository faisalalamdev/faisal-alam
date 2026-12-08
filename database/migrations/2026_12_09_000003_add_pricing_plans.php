<?php

use Database\Seeders\Content\PricingPlanSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Add the four starting packages (Laravel and WordPress, portfolio and e-commerce).
     */
    public function up(): void
    {
        (new PricingPlanSeeder)->insertMissing();
    }

    /**
     * Nothing to undo: plans can be edited or removed from the admin panel.
     */
    public function down(): void
    {
        //
    }
};
