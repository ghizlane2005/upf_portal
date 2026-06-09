<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Note;
use App\Models\User;
use App\Services\GradeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function __construct(private GradeService $gradeService) {}

    public function index(Request $request): View
    {
        $search = $request->query('search');
        $filiere_id = $request->query('filiere_id');
        $niveau = $request->query('niveau');
        $semester = $request->query('semester');
        $module_id = $request->query('module_id');
        $groupe_id = $request->query('groupe_id');
        
        $filieres = \App\Models\Filiere::all();
        $niveaux = \App\Models\Filiere::select('niveau')->distinct()->whereNotNull('niveau')->pluck('niveau');
        $semesters = \App\Models\Module::select('semester')->distinct()->whereNotNull('semester')->pluck('semester');
        $modules = \App\Models\Module::all();
        $groupes = \App\Models\Groupe::all();

        $query = User::where('role', 'etudiant')
            ->with(['notes' => function($q) use ($module_id, $semester) {
                if ($module_id) {
                    $q->where('module_id', $module_id);
                }
                if ($semester) {
                    $q->whereHas('module', function($q2) use ($semester) {
                        $q2->where('semester', $semester);
                    });
                }
            }, 'notes.module', 'filiere', 'groupes']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('matricule', 'like', "%{$search}%");
            });
        }

        if ($filiere_id) {
            $query->where('filiere_id', $filiere_id);
        }

        if ($niveau) {
            $query->whereHas('filiere', function($q) use ($niveau) {
                $q->where('niveau', $niveau);
            });
        }

        if ($groupe_id) {
            $query->whereHas('groupes', function($q) use ($groupe_id) {
                $q->where('groupes.id', $groupe_id);
            });
        }

        if ($module_id) {
            $query->whereHas('notes', function($q) use ($module_id) {
                $q->where('module_id', $module_id);
            });
        }

        if ($semester) {
            $query->whereHas('notes.module', function($q) use ($semester) {
                $q->where('semester', $semester);
            });
        }

        $students = $query->paginate(20)->withQueryString();
        $studentsData = [];

        foreach ($students as $student) {
            $modulesData = [];
            $sumFinal = 0;
            $countModules = 0;
            $radarLabels = [];
            $radarData = [];

            foreach ($student->notes as $note) {
                if ($module_id && $note->module_id != $module_id) continue;
                if ($semester && $note->module->semester != $semester) continue;

                $penaltyData = $this->gradeService->calculateAbsencePenalty($student->id, $note->module_id);
                $initialGrade = $this->gradeService->calculateFinal($note->cc1, $note->cc2, $note->examen) ?? 0;
                $finalGrade = max(0, $initialGrade - $penaltyData['penalty']);
                $coeff = 2; // Par défaut
                
                $studentGroupForModule = $student->groupes->where('module_id', $note->module_id)->first();
                $groupName = $studentGroupForModule ? $studentGroupForModule->name : '-';
                $noteSemester = $note->module->semester ?? 'Semestre N/A';

                $modulesData[] = [
                    'id' => $note->id,
                    'moduleName' => $note->module->name,
                    'moduleCode' => 'MOD-'.$note->module->id,
                    'semester' => $noteSemester,
                    'groupName' => $groupName,
                    'cc1' => $note->cc1,
                    'cc2' => $note->cc2,
                    'examen' => $note->examen,
                    'initialGrade' => $initialGrade,
                    'penalty' => $penaltyData['penalty'],
                    'absencesCount' => $penaltyData['count'] ?? 0,
                    'finalGrade' => $finalGrade,
                    'coeff' => $coeff,
                    'editUrl' => route('admin.notes.edit', $note->id)
                ];

                $sumFinal += $finalGrade;
                $countModules++;
                
                $radarLabels[] = substr($note->module->name, 0, 15);
                $radarData[] = $finalGrade;
            }

            if ($module_id && $countModules === 0) continue;

            $moyenneGenerale = $countModules > 0 ? round($sumFinal / $countModules, 2) : 0;
            $mentionLetter = $this->gradeService->letterGrade($moyenneGenerale);
            $mentionStr = match($mentionLetter) {
                'A' => 'Très Bien',
                'B' => 'Bien',
                'C' => 'Assez Bien',
                'D' => 'Passable',
                default => 'Ajourné'
            };

            $studentsData[] = [
                'id' => $student->id,
                'name' => $student->name,
                'matricule' => $student->matricule ?? 'ETU-' . date('Y') . '-' . str_pad($student->id, 4, '0', STR_PAD_LEFT),
                'filiere' => $student->filiere ? $student->filiere->name : 'Général / Sans filière',
                'moyenne' => $moyenneGenerale,
                'mention' => $mentionStr,
                'modulesBySemester' => collect($modulesData)->groupBy('semester')->toArray(),
                'radarLabels' => json_encode($radarLabels),
                'radarData' => json_encode($radarData)
            ];
        }

        $groupedStudents = collect($studentsData)->groupBy('filiere');

        return view('admin.notes.index', compact(
            'students', 'groupedStudents', 'search',
            'filieres', 'niveaux', 'semesters', 'modules', 'groupes',
            'filiere_id', 'niveau', 'semester', 'module_id', 'groupe_id'
        ));
    }

    public function edit(Note $note): View
    {
        $note->load(['student', 'module']);
        return view('admin.notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note): RedirectResponse
    {
        $validated = $request->validate([
            'cc1' => 'nullable|numeric|min:0|max:20',
            'cc2' => 'nullable|numeric|min:0|max:20',
            'examen' => 'nullable|numeric|min:0|max:20',
            'session' => 'required|in:normale,rattrapage',
            'annee_scolaire' => 'required|string|max:9',
        ]);

        $note->update($validated);

        return redirect()->route('admin.notes.index')->with('success', 'Note mise à jour avec succès.');
    }
}
