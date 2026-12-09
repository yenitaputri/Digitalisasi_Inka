<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatroliK3lh extends Model
{
    protected $table = 'patroli_k3lh';

    
protected $fillable = [
    'user_id',
    'nomor_dokumen',
    'tanggal_pemeriksaan',
    'nama_petugas',
    'lokasi_patroli',
    'bagian_vendor',
    'status',
];


    protected $casts = [
        'tanggal_pemeriksaan' => 'date',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(
            PatroliK3lhDetail::class,
            'patroli_k3lh_id'
        );
    }
    public function user()
{
    return $this->belongsTo(User::class);
}
}
