<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemilih', function (Blueprint $table) {
            $table->integer('id_pemilih', true);
            $table->integer('id_periode');
            $table->char('nik', 16)->unique('uq_pemilih_nik');
            $table->string('nama_lengkap', 100);
            $table->string('alamat', 255)->nullable();
            $table->string('rt_rw', 10)->nullable();
            $table->enum('status_pilih', ['belum', 'sudah'])->default('belum');

            $table->index('id_periode', 'idx_pemilih_periode');
            $table->foreign('id_periode', 'fk_pemilih_periode')
                ->references('id_periode')
                ->on('periode_pemilihan')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemilih');
    }
};
