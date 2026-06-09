<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbsenceJustificatif extends Model
{
    protected $fillable = [
        'absence_id',
        'file_path',
        'original_name',
        'mime',
        'status',
    ];

    public function absence(): BelongsTo
    {
        return $this->belongsTo(Absence::class);
    }
}
