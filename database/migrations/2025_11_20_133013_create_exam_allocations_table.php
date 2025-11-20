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
        Schema::create('exam_allocations', function (Blueprint $table) {
            $table->id();
            // Relasi ke exams (Jadwal)
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            // Relasi ke users (Mahasiswa)
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            // Relasi ke rooms (Ruangan)
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            // Status kehadiran peserta
            $table->enum('status', ['scheduled', 'present', 'absent'])->default('scheduled');
            $table->timestamps();
            $table->unique(['exam_id', 'mahasiswa_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_allocations');
    }
};
