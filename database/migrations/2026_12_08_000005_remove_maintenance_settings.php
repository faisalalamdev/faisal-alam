<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Maintenance mode was removed from Site settings: delete its stored values.
     */
    public function up(): void
    {
        DB::table('settings')->whereIn('key', ['maintenance', 'maintenanceEta'])->delete();
        Setting::flush();
    }

    public function down(): void
    {
        //
    }
};
