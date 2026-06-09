<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Professeur = 'professeur';
    case Etudiant = 'etudiant';
}
