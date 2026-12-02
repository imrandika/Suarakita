<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemilih', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')
                ->nullable()
                ->constrained('periode_pemilihan')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->string('nim', 20)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('email', 100)->unique();
            $table->string('password', 255);
            $table->boolean('status_memilih')->default(false);
            $table->timestamp('waktu_memilih')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemilih');
    }
};
