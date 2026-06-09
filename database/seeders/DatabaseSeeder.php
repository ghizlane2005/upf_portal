<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Absence;
use App\Models\CahierTexte;
use App\Models\ClassroomPost;
use App\Models\Demande;
use App\Models\EmploiDuTemps;
use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Module;
use App\Models\Note;
use App\Models\Reservation;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@univ.ma'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'matricule' => 'ADM001',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->call(DemoDataSeeder::class);
    }
}
