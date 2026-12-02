<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kandidat extends Model
{
    protected $table = 'kandidat';

    public $timestamps = false;

    protected $fillable = [
        'id_periode',
        'no_urut',
        'nama_kandidat',
        'foto',
        'visi',
        'misi',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodePemilihan::class, 'id_periode', 'id_periode');
    }

    public function suara(): HasMany
    {
        return $this->hasMany(Suara::class, 'kandidat_id');
    }
}
