<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kandidat extends Model
{
    protected $table = 'kandidat';

    protected $fillable = [
        'periode_id',
        'nomor_urut',
        'nama_ketua',
        'nama_wakil',
        'visi',
        'misi',
        'foto',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodePemilihan::class, 'periode_id');
    }

    public function suara(): HasMany
    {
        return $this->hasMany(Suara::class, 'kandidat_id');
    }
}
