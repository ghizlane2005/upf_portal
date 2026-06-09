<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    protected $fillable = [
        'user_id',
        'module_id',
        'cc1',
        'cc2',
        'examen',
        'session',
        'annee_scolaire',
    ];

    protected function casts(): array
    {
        return [
            'cc1' => 'decimal:2',
            'cc2' => 'decimal:2',
            'examen' => 'decimal:2',
            'moyenne' => 'decimal:2',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
