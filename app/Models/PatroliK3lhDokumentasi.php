<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatroliK3lhDokumentasi extends Model
{
    protected $table = 'patroli_k3lh_dokumentasis';

    protected $fillable = [
        'patroli_k3lh_detail_id',
        'file_path',
        'nama_file_asli',
        'mime_type',
        'ukuran_file',
    ];

    public function detail(): BelongsTo
    {
        return $this->belongsTo(
            PatroliK3lhDetail::class,
            'patroli_k3lh_detail_id'
        );
    }
}
