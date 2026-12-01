<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MuralInspection extends Model
{
    protected $fillable = [
        'mural_code',
        'mural_name',
        'site_type',
        'inspection_date',
        'condition',
        'affected_area_percent',
        'inspection_notes',
        'follow_up_priority',
    ];

    protected function casts(): array
    {
        return [
            'inspection_date' => 'date',
            'affected_area_percent' => 'integer',
        ];
    }

    // Each inspection belongs to one administrator
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
