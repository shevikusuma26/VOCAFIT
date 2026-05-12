<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_prices', function (Blueprint $table) {
            $table->id();
            $table->enum('category', ['mahasiswa_vokasi', 'mahasiswa_unesa', 'dosen_karyawan', 'umum'])->unique();
            $table->string('category_label');
            $table->unsignedInteger('price');
            $table->unsignedInteger('duration_days')->default(30);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_prices');
    }
};
