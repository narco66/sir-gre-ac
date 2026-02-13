<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Role::query()->orderBy('name');

        if ($request->filled('search')) {
            $query->where('name', 'ilike', "%{$request->search}%");
        }

        $roles = $query->paginate(20)->withQueryString();

        return view('admin.settings.roles.index', [
            'roles' => $roles,
        ]);
    }

    public function create(): View
    {
        return view('admin.settings.roles.create', [
            'permissions' => Permission::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ], [
            'name.required' => 'Le nom du rôle est obligatoire.',
            'name.max' => 'Le nom du rôle ne doit pas dépasser 255 caractères.',
            'name.unique' => 'Ce rôle existe déjà.',
            'permissions.array' => 'Les permissions doivent être une liste.',
            'permissions.*.exists' => 'Une permission sélectionnée est invalide.',
        ]);

        $role = Role::create(['name' => $validated['name']]);
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()
            ->route('admin.settings.roles.index')
            ->with('success', 'Rôle créé avec succès.');
    }

    public function edit(Role $role): View
    {
        $role->load('permissions');

        return view('admin.settings.roles.edit', [
            'role' => $role,
            'permissions' => Permission::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ], [
            'name.required' => 'Le nom du rôle est obligatoire.',
            'name.max' => 'Le nom du rôle ne doit pas dépasser 255 caractères.',
            'name.unique' => 'Ce rôle existe déjà.',
            'permissions.array' => 'Les permissions doivent être une liste.',
            'permissions.*.exists' => 'Une permission sélectionnée est invalide.',
        ]);

        $role->update(['name' => $validated['name']]);
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()
            ->route('admin.settings.roles.index')
            ->with('success', 'Rôle mis à jour avec succès.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->name === 'admin_technical') {
            return back()->with('error', 'Ce rôle système ne peut pas être supprimé.');
        }

        $role->delete();

        return redirect()
            ->route('admin.settings.roles.index')
            ->with('success', 'Rôle supprimé avec succès.');
    }
}
