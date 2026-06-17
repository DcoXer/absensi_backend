<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('daily_rate', 12, 2)->default(0);
            $table->decimal('overtime_rate_per_hour', 12, 2)->default(0);
            $table->time('work_start_time')->default('08:00:00');
            $table->time('work_end_time')->default('17:00:00');
            $table->timestamps();
        });

        // Seed one default row
        DB::table('salary_settings')->insert([
            'daily_rate'              => 150000,
            'overtime_rate_per_hour'  => 25000,
            'work_start_time'         => '08:00:00',
            'work_end_time'           => '17:00:00',
            'created_at'              => now(),
            'updated_at'              => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_settings');
    }
};
