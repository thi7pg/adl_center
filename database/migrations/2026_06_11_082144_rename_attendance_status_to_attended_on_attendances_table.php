<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('attendances', 'attendance_status')) {
            DB::statement('ALTER TABLE attendances CHANGE attendance_status attended TINYINT(1) NOT NULL DEFAULT 0');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('attendances', 'attended')) {
            DB::statement('ALTER TABLE attendances CHANGE attended attendance_status TINYINT(1) NOT NULL DEFAULT 0');
        }
    }
};
