<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Filiere extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'niveau',
    ];

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public function etudiants(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'etudiant');
    }
}
