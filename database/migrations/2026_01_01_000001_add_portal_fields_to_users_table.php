<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->string('student_id', 50)
                ->nullable()
                ->unique();

            $table->string('department', 100)
                ->nullable();

            $table->string('phone', 25)
                ->nullable();

            $table->enum('role', [
                'student',
                'admin'
            ])->default('student');

            $table->boolean('is_active')
                ->default(true);

            $table->index(['role', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropUnique(['student_id']);

            $table->dropIndex(['role', 'is_active']);

            $table->dropColumn([
                'student_id',
                'department',
                'phone',
                'role',
                'is_active'
            ]);
        });
    }
};