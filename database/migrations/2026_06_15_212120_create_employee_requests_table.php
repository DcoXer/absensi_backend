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
        Schema::create('employee_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['cuti', 'izin', 'sakit', 'lembur']);
            $table->date('start_date');
            $table->date('end_date')->nullable();    // null = single day (izin, lembur)
            $table->time('start_time')->nullable();  // lembur: jam mulai
            $table->time('end_time')->nullable();    // lembur: jam selesai
            $table->text('reason');
            $table->longText('attachment')->nullable(); // base64 surat dokter (sakit)
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_requests');
    }
};
