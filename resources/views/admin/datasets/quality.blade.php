@extends('layouts.admin')

@section('title', 'Qualité des données')
@section('header', 'Qualité des données')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $dataset->title }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $dataset->code }}</p>
            </div>
            <div class="text-right">
                @if($dataset->quality_score)
                    <p class="text-2xl font-semibold @if($dataset->quality_score >= 75) text-green-600 @elseif($dataset->quality_score >= 50) text-yellow-600 @else text-red-600 @endif">
                        {{ number_format($dataset->quality_score, 0) }}%
                    </p>
                    <p class="text-sm text-gray-500">Score qualité</p>
                @else
                    <p class="text-2xl font-semibold text-gray-400">-</p>
                    <p class="text-sm text-gray-500">Score qualité</p>
                @endif
            </div>
        </div>

        <div class="mt-4 flex items-center space-x-4">
            <a href="{{ route('admin.datasets.show', $dataset) }}" class="text-sm text-blue-600 hover:text-blue-800">Retour au dataset</a>
            @if($dataset->quality_assessed_at)
                <span class="text-sm text-gray-500">Dernière analyse : {{ $dataset->quality_assessed_at->format('d/m/Y H:i') }}</span>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Problèmes détectés</h3>
            <p class="text-sm text-gray-500">Liste des règles non satisfaites pour ce dataset.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Règle</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sévérité</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($issues as $issue)
                        @php
                            $severityValue = $issue->severity instanceof \BackedEnum ? $issue->severity->value : (string) $issue->severity;
                            $badge = $severityValue === 'critical' ? 'red' : ($severityValue === 'warning' ? 'yellow' : 'blue');
                        @endphp
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $issue->rule?->name ?? 'Règle' }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 text-xs rounded-full bg-{{ $badge }}-100 text-{{ $badge }}-800">
                                    {{ ucfirst($severityValue) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $issue->rule?->description ?? $issue->message ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $issue->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                Aucun problème détecté.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4">
            {{ $issues->links() }}
        </div>
    </div>
</div>
@endsection
