<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_schedules', function (Blueprint $table) {
            if (! Schema::hasColumn('work_schedules', 'gps_required')) {
                $table->boolean('gps_required')->default(true)->after('radius_meters');
            }
        });
    }

    public function down(): void
    {
        Schema::table('work_schedules', function (Blueprint $table) {
            if (Schema::hasColumn('work_schedules', 'gps_required')) {
                $table->dropColumn('gps_required');
            }
        });
    }
};
