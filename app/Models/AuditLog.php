<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'aksi',
        'modul',
        'target_id',
        'keterangan',
        'data_lama',
        'data_baru',
        'ip_address',
        'created_at',
    ];

    protected $casts = [
        'data_lama' => 'array',
        'data_baru' => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function catat(
        string $aksi,
        string $modul,
        ?int $targetId,
        string $keterangan,
        ?array $dataLama = null,
        ?array $dataBaru = null
    ): void {
        self::create([
            'user_id' => auth('web')->id(),
            'aksi' => $aksi,
            'modul' => $modul,
            'target_id' => $targetId,
            'keterangan' => $keterangan,
            'data_lama' => $dataLama,
            'data_baru' => $dataBaru,
            'ip_address' => request()->ip(),
            'created_at' => now(),
        ]);
    }
}
