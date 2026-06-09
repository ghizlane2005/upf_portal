<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\ClassroomComment;
use App\Models\ClassroomPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClassroomPostController extends Controller
{
    public function index(): View
    {
        $moduleIds = Auth::user()->modulesEnseignes()->pluck('modules.id');

        $posts = ClassroomPost::query()
            ->with(['module', 'user'])
            ->whereIn('module_id', $moduleIds)
            ->latest()
            ->paginate(12);

        $modules = Auth::user()->modulesEnseignes()->orderBy('name')->get();

        return view('professeur.classroom.index', compact('posts', 'modules'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'module_id' => ['required', 'exists:modules,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'is_pinned' => ['boolean'],
            'attachments.*' => ['file', 'max:10240'],
        ]);

        abort_unless(
            Auth::user()->modulesEnseignes()->where('modules.id', $validated['module_id'])->exists(),
            403
        );

        $post = ClassroomPost::query()->create([
            'module_id' => $validated['module_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'user_id' => Auth::id(),
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('classroom', 'public');
                $post->attachments()->create([
                    'name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime' => $file->getMimeType(),
                    'size' => $file->getSize(),
                ]);
            }
        }

        return redirect()->route('professeur.classroom.show', $post)->with('success', 'Publication créée.');
    }

    public function show(ClassroomPost $classroomPost): View
    {
        $classroomPost->load(['module', 'user', 'comments.user', 'attachments']);

        $moduleStudents = \App\Models\User::query()
            ->where('role', 'etudiant')
            ->whereHas('groupes', fn($q) => $q->where('module_id', $classroomPost->module_id))
            ->get();

        $studentsWhoCommented = $classroomPost->comments
            ->pluck('user')
            ->filter()
            ->unique('id');

        return view('professeur.classroom.show', [
            'post'                  => $classroomPost,
            'moduleStudents'        => $moduleStudents,
            'studentsWhoCommented'  => $studentsWhoCommented,
        ]);
    }

    public function downloadAttachment(\App\Models\ClassroomAttachment $attachment): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $attachment->load('post');
        // S'assurer que ce post appartient bien à un module enseigné par ce prof
        abort_unless(
            Auth::user()->modulesEnseignes()->where('modules.id', $attachment->post->module_id)->exists(),
            403
        );
        return Storage::disk('public')->download($attachment->file_path, $attachment->name);
    }
}
