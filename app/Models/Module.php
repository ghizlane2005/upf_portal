<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    protected $fillable = [
        'filiere_id',
        'name',
        'code',
        'credits',
        'semester',
    ];

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function groupes(): HasMany
    {
        return $this->hasMany(Groupe::class);
    }

    public function professeurs(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'module_professeur');
    }

    public function emploiDuTemps(): HasMany
    {
        return $this->hasMany(EmploiDuTemps::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function absences(): HasMany
    {
        return $this->hasMany(Absence::class);
    }

    public function classroomPosts(): HasMany
    {
        return $this->hasMany(ClassroomPost::class);
    }

    public function cahierTextes(): HasMany
    {
        return $this->hasMany(CahierTexte::class);
    }
}
