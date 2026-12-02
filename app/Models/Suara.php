<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Suara extends Model
{
    protected $table = 'suara';

    // Dinonaktifkan agar timestamp suara tidak bisa dikorelasikan dengan waktu_memilih pemilih (SEC-06)
    public $timestamps = false;

    protected $fillable = [
        'periode_id',
        'kandidat_id',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodePemilihan::class, 'periode_id');
    }

    public function kandidat(): BelongsTo
    {
        return $this->belongsTo(Kandidat::class, 'kandidat_id');
    }
}
