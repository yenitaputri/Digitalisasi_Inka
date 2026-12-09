<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatroliInspeksi extends Model
{
    protected $table = 'patroli_inspeksis';

    protected $fillable = [
        'user_id',
        'nomor_pemeriksaan',
        'tanggal_pemeriksaan',
        'kategori',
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

    protected $casts = [
        'tanggal_pemeriksaan' => 'date',
        'total_nilai' => 'decimal:2',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(PatroliInspeksiDetail::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
