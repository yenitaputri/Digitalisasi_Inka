<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatroliChecklistItem extends Model
{
    protected $table = 'patroli_checklist_items';

    protected $fillable = [
        'kategori',
        'kelompok',
        'nomor',
        'pertanyaan',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'nomor' => 'integer',
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(
            PatroliInspeksiDetail::class,
            'checklist_item_id'
        );
    }
}
