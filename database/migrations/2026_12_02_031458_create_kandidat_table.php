<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kandidat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')
                ->constrained('periode_pemilihan')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->unsignedTinyInteger('nomor_urut');
            $table->string('nama_ketua', 100);
            $table->string('nama_wakil', 100)->nullable();
            $table->text('visi');
            $table->text('misi');
            $table->string('foto', 255)->nullable();
            $table->timestamps();

            $table->unique(['periode_id', 'nomor_urut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kandidat');
    }
};
