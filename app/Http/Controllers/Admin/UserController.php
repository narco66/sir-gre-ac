<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with(['institution', 'roles'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('email', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        if ($request->filled('institution_id')) {
            $query->where('institution_id', $request->institution_id);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active === '1');
        }

        $users = $query->paginate(20)->withQueryString();

        return view('admin.settings.users.index', [
            'users' => $users,
            'roles' => Role::orderBy('name')->get(),
            'institutions' => Institution::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.settings.users.create', [
            'roles' => Role::orderBy('name')->get(),
            'institutions' => Institution::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'institution_id' => 'required|exists:institutions,id',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,name',
            'phone' => 'nullable|string|max:50',
            'position' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'email.required' => 'L’email est obligatoire.',
            'email.email' => 'L’email est invalide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'institution_id.required' => 'L’institution est obligatoire.',
            'institution_id.exists' => 'L’institution sélectionnée est invalide.',
            'roles.required' => 'Au moins un rôle est requis.',
            'roles.array' => 'Les rôles doivent être une liste.',
            'roles.min' => 'Au moins un rôle est requis.',
            'roles.*.exists' => 'Un rôle sélectionné est invalide.',
            'phone.max' => 'Le téléphone ne doit pas dépasser 50 caractères.',
            'position.max' => 'La fonction ne doit pas dépasser 100 caractères.',
            'is_active.boolean' => 'Le statut doit être un booléen.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'institution_id' => $validated['institution_id'],
            'phone' => $validated['phone'] ?? null,
            'position' => $validated['position'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        $user->syncRoles($validated['roles']);

        return redirect()
            ->route('admin.settings.users.show', $user)
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(User $user): View
    {
        $user->load(['institution', 'roles', 'permissions']);

        return view('admin.settings.users.show', [
            'user' => $user,
        ]);
    }

    public function edit(User $user): View
    {
        return view('admin.settings.users.edit', [
            'user' => $user,
            'roles' => Role::orderBy('name')->get(),
            'institutions' => Institution::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'institution_id' => 'required|exists:institutions,id',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,name',
            'phone' => 'nullable|string|max:50',
            'position' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'email.required' => 'L’email est obligatoire.',
            'email.email' => 'L’email est invalide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'institution_id.required' => 'L’institution est obligatoire.',
            'institution_id.exists' => 'L’institution sélectionnée est invalide.',
            'roles.required' => 'Au moins un rôle est requis.',
            'roles.array' => 'Les rôles doivent être une liste.',
            'roles.min' => 'Au moins un rôle est requis.',
            'roles.*.exists' => 'Un rôle sélectionné est invalide.',
            'phone.max' => 'Le téléphone ne doit pas dépasser 50 caractères.',
            'position.max' => 'La fonction ne doit pas dépasser 100 caractères.',
            'is_active.boolean' => 'Le statut doit être un booléen.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'institution_id' => $validated['institution_id'],
            'phone' => $validated['phone'] ?? null,
            'position' => $validated['position'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        if (!empty($validated['password'])) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        $user->syncRoles($validated['roles']);

        return redirect()
            ->route('admin.settings.users.show', $user)
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()
            ->route('admin.settings.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    public function toggle(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activé' : 'désactivé';

        return back()->with('success', "Utilisateur {$status}.");
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $newPassword = Str::random(12);

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        // Envoyer le nouveau mot de passe par email
        try {
            $user->notify(new \App\Notifications\PasswordReset($newPassword));
            return back()->with('success', "Mot de passe réinitialisé. Un email a été envoyé à {$user->email}.");
        } catch (\Exception $e) {
            // En cas d'échec d'envoi, afficher le mot de passe temporairement
            return back()->with('success', "Mot de passe réinitialisé. Email non envoyé. Mot de passe: {$newPassword}");
        }
    }
}
