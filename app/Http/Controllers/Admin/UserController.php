<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Concerns\HandlesCrudResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    use HandlesCrudResponse;

    public function index(\Illuminate\Http\Request $request): View
    {
        $role = $request->query('role');
        $search = $request->query('search');

        $query = User::query();

        if ($role && $role !== 'Tous les rôles') {
            $query->where('role', strtolower($role));
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('matricule', 'like', "%{$search}%");
            });
        }

        $users = $query->with('filiere')->latest()->paginate(15)->withQueryString();

        $stats = [
            'etudiant' => User::where('role', 'etudiant')->count(),
            'professeur' => User::where('role', 'professeur')->count(),
            'admin' => User::where('role', 'admin')->count(),
        ];

        return view('admin.users.index', compact('users', 'stats', 'role', 'search'));
    }

    public function create(): View
    {
        $roles = UserRole::cases();

        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request): RedirectResponse|JsonResponse
    {
        User::query()->create([
            ...$request->validated(),
            'password' => Hash::make($request->validated('password')),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return $this->crudSuccess($request, 'Utilisateur créé avec succès.', 'admin.users.index');
    }

    public function edit(User $user): View
    {
        $roles = UserRole::cases();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        unset($data['password'], $data['password_confirmation']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->validated('password'));
        }

        $data['is_active'] = $request->boolean('is_active', true);

        $user->update($data);

        return $this->crudSuccess($request, 'Utilisateur mis à jour.', 'admin.users.index');
    }

    public function destroy(\Illuminate\Http\Request $request, User $user): RedirectResponse|JsonResponse
    {
        if ($user->id === auth()->id()) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Action impossible.'], 403);
            }
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return $this->crudSuccess($request, 'Utilisateur supprimé.', 'admin.users.index');
    }
}
