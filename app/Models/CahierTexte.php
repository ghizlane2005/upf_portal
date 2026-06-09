<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CahierTexte extends Model
{
    protected $fillable = [
        'module_id',
        'professeur_id',
        'date',
        'contenu',
        'devoirs',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function professeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'professeur_id');
    }
}
