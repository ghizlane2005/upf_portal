<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CahierTexte;
use Illuminate\View\View;

class CahierTexteController extends Controller
{
    public function index(): View
    {
        $cahierTextes = CahierTexte::query()
            ->with(['module', 'professeur'])
            ->latest()
            ->paginate(15);

        return view('admin.cahier-textes.index', compact('cahierTextes'));
    }

    public function show(CahierTexte $cahierTexte): View
    {
        $cahierTexte->load(['module', 'professeur']);

        return view('admin.cahier-textes.show', compact('cahierTexte'));
    }
}
