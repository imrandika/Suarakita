<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kandidat', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('id_periode');
            $table->integer('no_urut');
            $table->string('nama_kandidat', 100);
            $table->string('foto', 255)->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();

            $table->unique(['id_periode', 'no_urut'], 'uq_kandidat_periode_nourut');
            $table->foreign('id_periode', 'fk_kandidat_periode')
                ->references('id_periode')
                ->on('periode_pemilihan')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kandidat');
    }
};
