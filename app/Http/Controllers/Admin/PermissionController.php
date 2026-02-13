<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Permission::query()->orderBy('name');

        if ($request->filled('search')) {
            $query->where('name', 'ilike', "%{$request->search}%");
        }

        $permissions = $query->paginate(30)->withQueryString();

        return view('admin.settings.permissions.index', [
            'permissions' => $permissions,
        ]);
    }

    public function create(): View
    {
        return view('admin.settings.permissions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
        ], [
            'name.required' => 'Le nom de la permission est obligatoire.',
            'name.max' => 'Le nom de la permission ne doit pas dépasser 255 caractères.',
            'name.unique' => 'Cette permission existe déjà.',
        ]);

        Permission::create(['name' => $validated['name']]);

        return redirect()
            ->route('admin.settings.permissions.index')
            ->with('success', 'Permission créée avec succès.');
    }

    public function edit(Permission $permission): View
    {
        return view('admin.settings.permissions.edit', [
            'permission' => $permission,
        ]);
    }

    public function update(Request $request, Permission $permission): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $permission->id,
        ], [
            'name.required' => 'Le nom de la permission est obligatoire.',
            'name.max' => 'Le nom de la permission ne doit pas dépasser 255 caractères.',
            'name.unique' => 'Cette permission existe déjà.',
        ]);

        $permission->update(['name' => $validated['name']]);

        return redirect()
            ->route('admin.settings.permissions.index')
            ->with('success', 'Permission mise à jour avec succès.');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        $permission->delete();

        return redirect()
            ->route('admin.settings.permissions.index')
            ->with('success', 'Permission supprimée avec succès.');
    }
}
