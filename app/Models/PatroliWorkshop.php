<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatroliWorkshop extends Model
{
    protected $table = 'patroli_workshop';

    protected $fillable = [
        'user_id',
        'nomor_pemeriksaan',
        'tanggal_pemeriksaan',
        'lokasi_patroli',
        'divisi',
        'nama_inspektor',
        'nama_mengetahui',
        'jabatan_mengetahui',
        'ttd_inspektor',
        'ttd_mengetahui',
        'total_nilai',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemeriksaan' => 'date',
            'total_nilai' => 'decimal:2',
        ];
    }

    public function details(): HasMany
    {
        return $this->hasMany(
            PatroliWorkshopDetail::class,
            'patroli_workshop_id'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
