<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatroliPerkantoranDetail extends Model
{
    protected $table = 'patroli_perkantoran_details';

    protected $fillable = [
        'patroli_perkantoran_id',
        'checklist_item_id',
        'kelompok',
        'nomor',
        'pertanyaan',
        'nilai',
        'keterangan',
    ];

    public function patroli(): BelongsTo
    {
        return $this->belongsTo(
            PatroliPerkantoran::class,
            'patroli_perkantoran_id'
        );
    }

    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(PatroliChecklistItem::class, 'checklist_item_id');
    }
}
