<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pencatatan_suara', function (Blueprint $table) {
            $table->integer('id_pencatatan', true);
            $table->integer('id_periode');
            $table->integer('id_kandidat');
            $table->integer('id_pemilih')->unique('uq_satu_pemilih_satu_suara');
            $table->dateTime('waktu_catat')->useCurrent();

            $table->foreign('id_periode', 'fk_suara_periode')
                ->references('id_periode')
                ->on('periode_pemilihan')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_kandidat', 'fk_suara_kandidat')
                ->references('id')
                ->on('kandidat')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_pemilih', 'fk_suara_pemilih')
                ->references('id_pemilih')
                ->on('pemilih')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pencatatan_suara');
    }
};
