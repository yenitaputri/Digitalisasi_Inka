<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatroliK3lhChecklistItem extends Model
{
    protected $table = 'patroli_k3lh_checklist_items';

    protected $fillable = [
        'kelompok',
        'urutan',
        'uraian_inspeksi',
        'is_active',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'is_active' => 'boolean',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(
            PatroliK3lhDetail::class,
            'checklist_item_id'
        );
    }
}
