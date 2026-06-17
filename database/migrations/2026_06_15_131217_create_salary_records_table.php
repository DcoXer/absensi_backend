<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('period_year');
            $table->unsignedTinyInteger('period_month');  // 1–12
            $table->unsignedInteger('total_present_days')->default(0);
            $table->unsignedInteger('total_overtime_minutes')->default(0);
            $table->decimal('daily_rate', 12, 2);          // snapshot saat hitung
            $table->decimal('overtime_rate_per_hour', 12, 2);
            $table->decimal('base_salary', 14, 2)->default(0);
            $table->decimal('overtime_salary', 14, 2)->default(0);
            $table->decimal('total_salary', 14, 2)->default(0);
            $table->enum('status', ['draft', 'paid'])->default('draft');
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'period_year', 'period_month']);
            $table->index(['period_year', 'period_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_records');
    }
};
