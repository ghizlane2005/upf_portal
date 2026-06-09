<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ProfileSelectionController extends Controller
{
    public function selectProfile(Request $request)
    {
        $request->validate([
            'role' => 'required|in:etudiant,professeur,admin',
            'filiere' => 'nullable|string',
            'niveau' => 'nullable|string',
        ]);

        // Stocker les informations de sélection en session
        Session::put('selected_role', $request->role);
        Session::put('selected_filiere', $request->filiere);
        Session::put('selected_niveau', $request->niveau);

        // Rediriger selon le rôle sélectionné
        switch ($request->role) {
            case 'etudiant':
                return redirect()->route('login')->with('info', 'Connectez-vous en tant qu\'étudiant');
            case 'professeur':
                return redirect()->route('login')->with('info', 'Connectez-vous en tant que professeur');
            case 'admin':
                return redirect()->route('login')->with('info', 'Connectez-vous en tant qu\'administrateur');
            default:
                return redirect()->route('login');
        }
    }
}
