<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'complaint_status_histories',
            function (Blueprint $table) {

                $table->id();

                $table->foreignId('complaint_id')
                    ->constrained('complaints')
                    ->cascadeOnDelete();

                $table->foreignId('changed_by')
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->string('event', 30)
                    ->default('status_changed');

                $table->string('previous_status', 30)
                    ->nullable();

                $table->string('new_status', 30);

                $table->text('notes')
                    ->nullable();

                $table->timestamps();

                $table->index([
                    'complaint_id',
                    'created_at'
                ]);
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'complaint_status_histories'
        );
    }
};