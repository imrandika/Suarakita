<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodePemilihan extends Model
{
    protected $table = 'periode_pemilihan';

    protected $primaryKey = 'id_periode';

    public $timestamps = false;

    protected $fillable = [
        'nama_periode',
        'status',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function kandidat(): HasMany
    {
        return $this->hasMany(Kandidat::class, 'id_periode', 'id_periode')
            ->orderBy('no_urut');
    }

    public function pemilih(): HasMany
    {
        return $this->hasMany(Pemilih::class, 'id_periode', 'id_periode');
    }

    public function pencatatanSuara(): HasMany
    {
        return $this->hasMany(PencatatanSuara::class, 'id_periode', 'id_periode');
    }

    public static function getAktif(): ?self
    {
        return self::where('status', 'aktif')->first();
    }

    public function isSedangBerlangsung(): bool
    {
        return $this->status === 'aktif'
            && now()->between(
                $this->tanggal_mulai->copy()->startOfDay(),
                $this->tanggal_selesai->copy()->endOfDay()
            );
    }

    public function isSudahMulai(): bool
    {
        return now()->greaterThanOrEqualTo($this->tanggal_mulai->copy()->startOfDay());
    }
}
