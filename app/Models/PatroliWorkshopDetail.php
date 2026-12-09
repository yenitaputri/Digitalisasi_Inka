<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatroliWorkshopDetail extends Model
{
    protected $table = 'patroli_workshop_details';

    protected $fillable = [
        'patroli_workshop_id',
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
            PatroliWorkshop::class,
            'patroli_workshop_id'
        );
    }

    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(PatroliChecklistItem::class, 'checklist_item_id');
    }
}
