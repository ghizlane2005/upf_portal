<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\ClassroomAttachment;
use App\Models\ClassroomComment;
use App\Models\ClassroomPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClassroomController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $moduleIds = $user->groupes()->pluck('module_id');

        // All posts for the user's modules, grouped by module
        $postsByModule = ClassroomPost::query()
            ->with(['module.professeurs', 'user', 'attachments', 'comments'])
            ->whereIn('module_id', $moduleIds)
            ->orderByDesc('is_pinned')
            ->latest()
            ->get()
            ->groupBy('module_id');

        // All modules the student belongs to
        $modules = \App\Models\Module::with('professeurs')
            ->whereIn('id', $moduleIds)
            ->get();

        // Selected module from URL
        $selectedModuleId = request('module', $modules->first()?->id);

        return view('etudiant.classroom.index', compact('postsByModule', 'modules', 'selectedModuleId'));
    }

    public function show(ClassroomPost $classroomPost): View
    {
        $moduleIds = Auth::user()->groupes()->pluck('module_id');
        abort_unless($moduleIds->contains($classroomPost->module_id), 403);

        $classroomPost->load(['module', 'user', 'comments.user', 'attachments']);

        return view('etudiant.classroom.show', ['post' => $classroomPost]);
    }

    public function comment(Request $request, ClassroomPost $classroomPost): RedirectResponse
    {
        $moduleIds = Auth::user()->groupes()->pluck('module_id');
        abort_unless($moduleIds->contains($classroomPost->module_id), 403);

        $request->validate(['content' => ['required', 'string', 'max:2000']]);

        ClassroomComment::query()->create([
            'classroom_post_id' => $classroomPost->id,
            'user_id' => Auth::id(),
            'content' => $request->input('content'),
        ]);

        return back()->with('success', 'Commentaire ajouté.');
    }

    public function downloadAttachment(ClassroomAttachment $attachment): StreamedResponse
    {
        $attachment->load('post');
        $moduleIds = Auth::user()->groupes()->pluck('module_id');
        abort_unless($moduleIds->contains($attachment->post->module_id), 403);

        return Storage::disk('public')->download($attachment->file_path, $attachment->name);
    }
}
