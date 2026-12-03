<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pemilih extends Authenticatable
{
    protected $table = 'pemilih';

    protected $primaryKey = 'id_pemilih';

    public $timestamps = false;

    protected $fillable = [
        'id_periode',
        'nik',
        'nama_lengkap',
        'alamat',
        'rt_rw',
        'status_pilih',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodePemilihan::class, 'id_periode', 'id_periode');
    }

    public function pencatatanSuara(): HasOne
    {
        return $this->hasOne(PencatatanSuara::class, 'id_pemilih', 'id_pemilih');
    }

    public function sudahMemilih(): bool
    {
        return $this->status_pilih === 'sudah';
    }
}
