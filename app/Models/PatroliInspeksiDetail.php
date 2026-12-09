<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatroliInspeksiDetail extends Model
{
    protected $table = 'patroli_inspeksi_details';

    protected $fillable = [
        'patroli_inspeksi_id',
        'checklist_item_id',
        'kelompok',
        'nomor',
        'pertanyaan',
        'nilai',
        'keterangan',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
        'nomor' => 'integer',
    ];

    public function patroliInspeksi(): BelongsTo
    {
        return $this->belongsTo(PatroliInspeksi::class);
    }

    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(PatroliChecklistItem::class, 'checklist_item_id');
    }
}
