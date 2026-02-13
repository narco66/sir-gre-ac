@extends('layouts.admin')

@section('title', 'Workflows')
@section('header', 'Workflows de validation')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-gray-600">Suivez l'état des validations de jeux de données et des imports.</p>
    </div>

    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Titre ou code dataset"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">État</label>
                <select name="state" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous</option>
                    @foreach($states as $state)
                        <option value="{{ $state->value }}" {{ request('state') === $state->value ? 'selected' : '' }}>
                            {{ $state->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 transition">
                    Filtrer
                </button>
                <a href="{{ route('admin.workflows.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dataset</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">État</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dernière action</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Par</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mis à jour</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($workflows as $workflow)
                    @php
                        $state = $workflow->state instanceof \BackedEnum ? $workflow->state->value : (string) $workflow->state;
                        $badge = $state === 'published' ? 'green' : ($state === 'in_review' ? 'yellow' : ($state === 'rejected' ? 'red' : 'blue'));
                        $lastAction = $workflow->getLastAction();
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div>
                                <a href="{{ route('admin.datasets.show', $workflow->dataset) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                    {{ $workflow->dataset?->title ?? '-' }}
                                </a>
                                <p class="text-xs text-gray-500">{{ $workflow->dataset?->code ?? '-' }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full bg-{{ $badge }}-100 text-{{ $badge }}-800">
                                {{ $workflow->state?->label() ?? ucfirst($state) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $lastAction?->action?->label() ?? $lastAction?->action ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $lastAction?->user?->name ?? $workflow->publisher?->name ?? $workflow->validator?->name ?? $workflow->reviewer?->name ?? $workflow->submitter?->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $workflow->updated_at?->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            <a href="{{ route('admin.datasets.show', $workflow->dataset) }}" class="text-blue-600 hover:text-blue-800">
                                Ouvrir
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                            Aucun workflow trouvé.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">
            {{ $workflows->links() }}
        </div>
    </div>
</div>
@endsection
