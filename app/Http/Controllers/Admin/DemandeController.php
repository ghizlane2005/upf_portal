<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Demande;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DemandeController extends Controller
{
    public function index(): View
    {
        $demandes = Demande::query()->with('user')->latest()->paginate(15);

        return view('admin.demandes.index', compact('demandes'));
    }

    public function approve(Request $request, Demande $demande): RedirectResponse
    {
        $request->validate(['admin_notes' => ['nullable', 'string', 'max:1000']]);

        $demande->update([
            'status' => 'approved',
            'admin_notes' => $request->input('admin_notes'),
        ]);

        $pdf = Pdf::loadHtml($this->renderPdfDocument($demande));
        $documentPath = sprintf('demandes/documents/demande_%d_%s.pdf', $demande->id, now()->format('YmdHis'));
        Storage::disk('public')->put($documentPath, $pdf->output());

        $demande->update(['document_path' => $documentPath]);

        return back()->with('success', 'Demande approuvée et document généré.');
    }

    public function reject(Request $request, Demande $demande): RedirectResponse
    {
        $request->validate(['admin_notes' => ['nullable', 'string', 'max:1000']]);

        $demande->update([
            'status' => 'rejected',
            'admin_notes' => $request->input('admin_notes'),
        ]);

        return back()->with('success', 'Demande rejetée.');
    }

    private function renderPdfDocument(Demande $demande): string
    {
        return sprintf(
            '<html><head><meta charset="utf-8"/><style>body{font-family:Arial,Helvetica,sans-serif;font-size:14px;}h1{color:#1f2937;}table{width:100%%;border-collapse:collapse;margin-top:20px;}td{padding:8px;border:1px solid #ddd;}</style></head><body><h1>Document de demande</h1><p><strong>Demandeur :</strong> %s</p><p><strong>Type :</strong> %s</p><p><strong>Objet :</strong> %s</p><p><strong>Description :</strong> %s</p><p><strong>Statut :</strong> %s</p><p><strong>Notes admin :</strong> %s</p><table><tr><td>Date de validation</td><td>%s</td></tr><tr><td>Référence</td><td>%d</td></tr></table></body></html>',
            e($demande->user->name),
            e($demande->type),
            e($demande->subject),
            e($demande->description),
            e($demande->status),
            e($demande->admin_notes ?: 'Aucune'),
            now()->format('d/m/Y H:i'),
            $demande->id,
        );
    }
}
