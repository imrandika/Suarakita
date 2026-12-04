<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_pemilihan', function (Blueprint $table) {
            $table->integer('id_periode', true);
            $table->string('nama_periode', 100);
            $table->enum('status', ['draft', 'aktif', 'selesai'])->default('draft');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_pemilihan');
    }
};
