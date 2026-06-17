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
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id')->unique()->nullable()->after('id');
            $table->string('phone')->nullable()->after('email');
            $table->string('face_photo')->nullable()->after('phone');
            $table->enum('role', ['admin', 'employee'])->default('employee')->after('face_photo');
            $table->boolean('is_active')->default(false)->after('role');

            $table->index('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn(['employee_id', 'phone', 'face_photo', 'role', 'is_active']);
        });
    }
};
