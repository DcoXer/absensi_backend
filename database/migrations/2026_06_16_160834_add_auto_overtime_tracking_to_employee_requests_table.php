<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('employee_requests', function (Blueprint $table) {
            // Timestamp otomatis saat face verify mulai lembur
            $table->timestamp('started_at')->nullable()->after('attachment');
            // Timestamp otomatis saat face verify selesai lembur
            $table->timestamp('ended_at')->nullable()->after('started_at');
            // Total menit lembur, dihitung otomatis dari ended_at - started_at
            $table->unsignedSmallInteger('total_overtime_minutes')->nullable()->after('ended_at');
            // Hapus actual_end_time karena diganti ended_at
            $table->dropColumn('actual_end_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_requests', function (Blueprint $table) {
            $table->dropColumn(['started_at', 'ended_at', 'total_overtime_minutes']);
            $table->time('actual_end_time')->nullable()->after('is_end_face_verified');
        });
    }
};
