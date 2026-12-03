<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PencatatanSuara extends Model
{
    protected $table = 'pencatatan_suara';

    protected $primaryKey = 'id_pencatatan';

    public $timestamps = false;

    protected $fillable = [
        'id_periode',
        'id_kandidat',
        'id_pemilih',
        'waktu_catat',
    ];

    protected $casts = [
        'waktu_catat' => 'datetime',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodePemilihan::class, 'id_periode', 'id_periode');
    }

    public function kandidat(): BelongsTo
    {
        return $this->belongsTo(Kandidat::class, 'id_kandidat', 'id');
    }

    public function pemilih(): BelongsTo
    {
        return $this->belongsTo(Pemilih::class, 'id_pemilih', 'id_pemilih');
    }
}
