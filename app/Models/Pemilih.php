<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pemilih extends Authenticatable
{
    protected $table = 'pemilih';

    protected $fillable = [
        'periode_id',
        'nim',
        'nama_lengkap',
        'email',
        'password',
        'status_memilih',
        'waktu_memilih',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'status_memilih' => 'boolean',
        'waktu_memilih' => 'datetime',
        'password' => 'hashed',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodePemilihan::class, 'periode_id');
    }
}
