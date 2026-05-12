<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coach_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->enum('type', ['senam', 'boxing', 'yoga', 'pilates', 'zumba', 'crossfit', 'other'])->default('other');
            $table->date('schedule_date');
            $table->time('schedule_time');
            $table->unsignedInteger('duration_minutes')->default(60);
            $table->unsignedInteger('capacity');
            $table->string('location')->default('Studio A');
            $table->enum('status', ['active', 'cancelled', 'completed'])->default('active');
            $table->boolean('requires_membership')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
