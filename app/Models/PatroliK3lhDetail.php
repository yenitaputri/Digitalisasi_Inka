<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatroliK3lhDetail extends Model
{
    protected $table = 'patroli_k3lh_details';

    protected $fillable = [
        'patroli_k3lh_id',
        'checklist_item_id',
        'penilaian',
        'deskripsi_temuan',
        'keterangan',
    ];

    public function patroli(): BelongsTo
    {
        return $this->belongsTo(
            PatroliK3lh::class,
            'patroli_k3lh_id'
        );
    }

    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(
            PatroliK3lhChecklistItem::class,
            'checklist_item_id'
        );
    }

    public function dokumentasis(): HasMany
    {
        return $this->hasMany(
            PatroliK3lhDokumentasi::class,
            'patroli_k3lh_detail_id'
        );
    }
}
