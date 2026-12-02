<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodePemilihan extends Model
{
    protected $table = 'periode_pemilihan';

    protected $fillable = [
        'nama_kegiatan',
        'waktu_mulai',
        'waktu_selesai',
        'status_aktif',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'status_aktif' => 'boolean',
    ];

    public function kandidat(): HasMany
    {
        return $this->hasMany(Kandidat::class, 'periode_id')->orderBy('nomor_urut');
    }

    public function suara(): HasMany
    {
        return $this->hasMany(Suara::class, 'periode_id');
    }

    public function pemilih(): HasMany
    {
        return $this->hasMany(Pemilih::class, 'periode_id');
    }

    public static function getAktif(): ?self
    {
        return self::where('status_aktif', true)->first();
    }

    public function isSedangBerlangsung(): bool
    {
        return $this->status_aktif && now()->between($this->waktu_mulai, $this->waktu_selesai);
    }

    public function isSudahMulai(): bool
    {
        return now()->greaterThanOrEqualTo($this->waktu_mulai);
    }
}
