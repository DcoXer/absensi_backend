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
            // Foto muka + timestamp saat mulai lembur
            $table->longText('start_photo')->nullable()->after('attachment');
            $table->boolean('is_start_face_verified')->default(false)->after('start_photo');

            // Foto muka + timestamp saat selesai lembur
            $table->longText('end_photo')->nullable()->after('is_start_face_verified');
            $table->boolean('is_end_face_verified')->default(false)->after('end_photo');

            // Waktu aktual selesai lembur (dari endpoint end-overtime)
            $table->time('actual_end_time')->nullable()->after('is_end_face_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_requests', function (Blueprint $table) {
            $table->dropColumn([
                'start_photo',
                'is_start_face_verified',
                'end_photo',
                'is_end_face_verified',
                'actual_end_time',
            ]);
        });
    }
};
