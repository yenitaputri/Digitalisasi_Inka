<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyBriefing extends Model
{
    protected $table = 'safety_briefings';

    protected $fillable = [
        'nama_kegiatan',
        'divisi',
        'petugas_1',
        'petugas_2',
        'tanggal',
        'waktu',
        'lokasi',
        'status',
        'deskripsi',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}