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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_allocation_id')->constrained('exam_allocations')->cascadeOnDelete();
            $table->timestamp('scanned_at');
            $table->string('device_uuid')->nullable(); // ID unik HP (dari Android)
            $table->string('latitude')->nullable(); // Opsional: Lokasi GPS saat scan
            $table->string('longitude')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
