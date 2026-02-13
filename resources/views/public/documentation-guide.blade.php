@extends('layouts.portal')

@section('title', $guide['title'])
@section('meta_description', $guide['intro'])

@php
    $colorMap = [
        'blue' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-200', 'text' => 'text-blue-700', 'icon' => 'text-blue-500'],
        'emerald' => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-200', 'text' => 'text-emerald-700', 'icon' => 'text-emerald-500'],
        'amber' => ['bg' => 'bg-amber-50', 'border' => 'border-amber-200', 'text' => 'text-amber-700', 'icon' => 'text-amber-500'],
        'violet' => ['bg' => 'bg-violet-50', 'border' => 'border-violet-200', 'text' => 'text-violet-700', 'icon' => 'text-violet-500'],
    ];
    $colors = $colorMap[$guide['color'] ?? 'blue'] ?? $colorMap['blue'];
@endphp

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 py-16 sm:py-20 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.1\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
        <div class="relative mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[
                ['label' => __('portal.nav.home'), 'url' => route('home')],
                ['label' => __('portal.documentation.title'), 'url' => route('documentation.index')],
                ['label' => $guide['title']],
            ]" class="text-white/70" />

            <div class="mt-8 flex flex-col lg:flex-row lg:items-start lg:justify-between gap-8">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="inline-flex items-center rounded-full {{ $colors['bg'] }} px-3 py-1 text-sm font-medium {{ $colors['text'] }}">
                            v{{ $guide['version'] ?? '1.0' }}
                        </span>
                        @if(!empty($guide['updated']))
                            <span class="text-slate-400 text-sm">
                                Mis a jour le {{ \Carbon\Carbon::parse($guide['updated'])->format('d/m/Y') }}
                            </span>
                        @endif
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-display text-white mb-4">{{ $guide['title'] }}</h1>
                    <p class="text-lg text-slate-300 max-w-2xl">{{ $guide['intro'] }}</p>
                </div>
                @if(!empty($guide['downloadable']))
                    <div class="flex-shrink-0">
                        <a href="{{ route('documentation.download', $guide['slug']) }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white px-5 py-3 rounded-lg transition-colors border border-white/20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Télécharger PDF
                        </a>
                    </div>
                @endif
            </div>

            {{-- Table of Contents --}}
            @if(count($guide['sections']) > 3)
                <nav class="mt-10 p-4 bg-white/5 rounded-xl border border-white/10">
                    <h2 class="text-sm font-semibold text-white/80 uppercase tracking-wide mb-3">Sommaire</h2>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-2">
                        @foreach($guide['sections'] as $index => $section)
                            <a href="#{{ $section['id'] ?? 'section-'.$index }}" class="text-sm text-slate-300 hover:text-white transition-colors flex items-center gap-2">
                                <span class="w-5 h-5 rounded bg-white/10 flex items-center justify-center text-xs">{{ $index + 1 }}</span>
                                {{ $section['title'] }}
                            </a>
                        @endforeach
                    </div>
                </nav>
            @endif
        </div>
    </section>

    {{-- Content Sections --}}
    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-12">
                @foreach($guide['sections'] as $index => $section)
                    <article id="{{ $section['id'] ?? 'section-'.$index }}" class="scroll-mt-24">
                        <div class="flex items-start gap-4 mb-6">
                            @if(!empty($section['icon']))
                                <div class="flex-shrink-0 w-12 h-12 rounded-xl {{ $colors['bg'] }} flex items-center justify-center">
                                    <x-dynamic-icon :name="$section['icon']" class="w-6 h-6 {{ $colors['icon'] }}" />
                                </div>
                            @else
                                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center">
                                    <span class="text-lg font-bold text-slate-400">{{ $index + 1 }}</span>
                                </div>
                            @endif
                            <div>
                                <h2 class="text-xl sm:text-2xl font-display text-slate-900">{{ $section['title'] }}</h2>
                                @if(!empty($section['content']))
                                    <p class="mt-2 text-slate-600">{{ $section['content'] }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="ml-0 sm:ml-16 space-y-6">
                            {{-- Items List --}}
                            @if(!empty($section['items']) && is_array($section['items']))
                                <ul class="space-y-3">
                                    @foreach($section['items'] as $item)
                                        <li class="flex items-start gap-3">
                                            <svg class="w-5 h-5 {{ $colors['icon'] }} flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            <span class="text-slate-700">{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            {{-- Features List --}}
                            @if(!empty($section['features']) && is_array($section['features']))
                                <div class="grid sm:grid-cols-2 gap-4">
                                    @foreach($section['features'] as $feature)
                                        <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-lg">
                                            <svg class="w-5 h-5 {{ $colors['icon'] }} flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            <span class="text-slate-700">{{ $feature }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Steps --}}
                            @if(!empty($section['steps']) && is_array($section['steps']))
                                <div class="relative">
                                    <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-slate-200"></div>
                                    <ol class="space-y-6">
                                        @foreach($section['steps'] as $stepIndex => $step)
                                            <li class="relative pl-10">
                                                <div class="absolute left-0 w-8 h-8 rounded-full {{ $colors['bg'] }} flex items-center justify-center {{ $colors['text'] }} font-bold text-sm border-2 {{ $colors['border'] }}">
                                                    {{ $stepIndex + 1 }}
                                                </div>
                                                <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-sm">
                                                    <p class="text-slate-700">{{ $step }}</p>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>
                            @endif

                            {{-- Table --}}
                            @if(!empty($section['table']))
                                <div class="overflow-x-auto rounded-lg border border-slate-200">
                                    <table class="min-w-full divide-y divide-slate-200">
                                        <thead class="bg-slate-50">
                                            <tr>
                                                @foreach($section['table']['headers'] as $header)
                                                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">{{ $header }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-slate-200">
                                            @foreach($section['table']['rows'] as $row)
                                                <tr class="hover:bg-slate-50">
                                                    @foreach($row as $cell)
                                                        <td class="px-4 py-3 text-sm text-slate-700">{{ $cell }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            {{-- Statuses --}}
                            @if(!empty($section['statuses']))
                                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($section['statuses'] as $status)
                                        @php
                                            $statusColors = [
                                                'slate' => 'bg-slate-100 text-slate-700 border-slate-300',
                                                'blue' => 'bg-blue-100 text-blue-700 border-blue-300',
                                                'amber' => 'bg-amber-100 text-amber-700 border-amber-300',
                                                'emerald' => 'bg-emerald-100 text-emerald-700 border-emerald-300',
                                                'green' => 'bg-green-100 text-green-700 border-green-300',
                                                'red' => 'bg-red-100 text-red-700 border-red-300',
                                            ];
                                        @endphp
                                        <div class="p-4 rounded-lg border {{ $statusColors[$status['color']] ?? $statusColors['slate'] }}">
                                            <div class="font-mono font-semibold text-sm mb-1">{{ $status['name'] }}</div>
                                            <div class="text-xs opacity-80">{{ $status['desc'] }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Fields Table --}}
                            @if(!empty($section['fields']))
                                <div class="overflow-x-auto rounded-lg border border-slate-200">
                                    <table class="min-w-full divide-y divide-slate-200">
                                        <thead class="bg-slate-50">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Champ</th>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Type</th>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Requis</th>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Description</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-slate-200">
                                            @foreach($section['fields'] as $field)
                                                <tr class="hover:bg-slate-50">
                                                    <td class="px-4 py-3 text-sm font-mono text-slate-900">{{ $field['name'] }}</td>
                                                    <td class="px-4 py-3 text-sm">
                                                        <span class="inline-flex px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xs font-mono">{{ $field['type'] }}</span>
                                                    </td>
                                                    <td class="px-4 py-3 text-sm">
                                                        @if($field['required'])
                                                            <span class="inline-flex px-2 py-0.5 rounded bg-red-100 text-red-700 text-xs font-semibold">Oui</span>
                                                        @else
                                                            <span class="inline-flex px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xs">Non</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-3 text-sm text-slate-600">{{ $field['desc'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            {{-- Checks List --}}
                            @if(!empty($section['checks']))
                                <div class="grid sm:grid-cols-2 gap-4">
                                    @foreach($section['checks'] as $check)
                                        <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-lg border border-slate-200">
                                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                            <div>
                                                <div class="font-semibold text-slate-900 text-sm">{{ $check['name'] }}</div>
                                                <div class="text-slate-600 text-sm mt-0.5">{{ $check['desc'] }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Workflow --}}
                            @if(!empty($section['workflow']))
                                <div class="overflow-x-auto">
                                    <div class="flex items-center gap-2 min-w-max py-4">
                                        @foreach($section['workflow'] as $wfIndex => $wf)
                                            <div class="flex items-center">
                                                <div class="flex flex-col items-center">
                                                    <div class="w-12 h-12 rounded-full {{ $colors['bg'] }} flex items-center justify-center {{ $colors['text'] }} font-bold">
                                                        {{ $wfIndex + 1 }}
                                                    </div>
                                                    <div class="mt-2 text-center">
                                                        <div class="font-semibold text-slate-900 text-sm">{{ $wf['state'] }}</div>
                                                        <div class="text-xs text-slate-500">{{ $wf['actor'] }}</div>
                                                        <div class="text-xs text-slate-600 mt-1 max-w-24">{{ $wf['action'] }}</div>
                                                    </div>
                                                </div>
                                                @if($wfIndex < count($section['workflow']) - 1)
                                                    <svg class="w-8 h-8 text-slate-300 mx-2" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                                    </svg>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- Dimensions/Weights --}}
                            @if(!empty($section['dimensions']))
                                <div class="space-y-3">
                                    @foreach($section['dimensions'] as $dim)
                                        <div class="bg-white rounded-lg border border-slate-200 p-4">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="font-semibold text-slate-900">{{ $dim['name'] }}</span>
                                                <span class="text-sm font-mono {{ $colors['text'] }}">{{ $dim['weight'] }}</span>
                                            </div>
                                            <div class="text-sm text-slate-600">{{ $dim['desc'] }}</div>
                                            <div class="mt-2 h-2 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="{{ str_replace('bg-', 'bg-', str_replace('50', '500', $colors['bg'])) }} h-full rounded-full" style="width: {{ $dim['weight'] }}"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Endpoints --}}
                            @if(!empty($section['endpoints']))
                                <div class="space-y-3">
                                    @foreach($section['endpoints'] as $endpoint)
                                        @php
                                            $methodColors = [
                                                'GET' => 'bg-emerald-100 text-emerald-700',
                                                'POST' => 'bg-blue-100 text-blue-700',
                                                'PUT' => 'bg-amber-100 text-amber-700',
                                                'PATCH' => 'bg-orange-100 text-orange-700',
                                                'DELETE' => 'bg-red-100 text-red-700',
                                            ];
                                        @endphp
                                        <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-lg border border-slate-200 hover:border-slate-300 transition-colors">
                                            <span class="inline-flex px-2 py-1 rounded text-xs font-bold font-mono {{ $methodColors[$endpoint['method']] ?? 'bg-slate-100 text-slate-700' }}">
                                                {{ $endpoint['method'] }}
                                            </span>
                                            <code class="flex-1 text-sm font-mono text-slate-700">{{ $endpoint['path'] }}</code>
                                            <span class="text-sm text-slate-500">{{ $endpoint['desc'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Parameters --}}
                            @if(!empty($section['params']))
                                <div class="overflow-x-auto rounded-lg border border-slate-200">
                                    <table class="min-w-full divide-y divide-slate-200">
                                        <thead class="bg-slate-50">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Parametre</th>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Type</th>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Description</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-slate-200">
                                            @foreach($section['params'] as $param)
                                                <tr class="hover:bg-slate-50">
                                                    <td class="px-4 py-3 text-sm font-mono text-slate-900">{{ $param['name'] }}</td>
                                                    <td class="px-4 py-3 text-sm">
                                                        <span class="inline-flex px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xs font-mono">{{ $param['type'] }}</span>
                                                    </td>
                                                    <td class="px-4 py-3 text-sm text-slate-600">{{ $param['desc'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            {{-- Rate Limits --}}
                            @if(!empty($section['limits']))
                                <div class="grid sm:grid-cols-3 gap-4">
                                    @foreach($section['limits'] as $limit)
                                        <div class="bg-white rounded-lg border border-slate-200 p-4 text-center">
                                            <div class="text-lg font-bold {{ $colors['text'] }}">{{ $limit['requests'] }}</div>
                                            <div class="text-sm font-semibold text-slate-900 mt-1">{{ $limit['tier'] }}</div>
                                            <div class="text-xs text-slate-500 mt-1">Burst: {{ $limit['burst'] }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Error Codes --}}
                            @if(!empty($section['codes']))
                                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    @foreach($section['codes'] as $code)
                                        @php
                                            $codeColor = match(true) {
                                                str_starts_with($code['code'], '2') => 'border-emerald-200 bg-emerald-50',
                                                str_starts_with($code['code'], '4') => 'border-amber-200 bg-amber-50',
                                                str_starts_with($code['code'], '5') => 'border-red-200 bg-red-50',
                                                default => 'border-slate-200 bg-slate-50',
                                            };
                                        @endphp
                                        <div class="p-3 rounded-lg border {{ $codeColor }}">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="font-mono font-bold text-slate-900">{{ $code['code'] }}</span>
                                                <span class="text-sm font-medium text-slate-700">{{ $code['name'] }}</span>
                                            </div>
                                            <div class="text-xs text-slate-600">{{ $code['desc'] }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Code Example --}}
                            @if(!empty($section['code']))
                                <div class="rounded-lg overflow-hidden border border-slate-200">
                                    <div class="bg-slate-800 px-4 py-2 flex items-center justify-between">
                                        <span class="text-xs font-mono text-slate-400">{{ $section['code']['language'] ?? 'code' }}</span>
                                        <button onclick="navigator.clipboard.writeText(this.closest('.rounded-lg').querySelector('code').textContent)" class="text-xs text-slate-400 hover:text-white transition-colors">
                                            Copier
                                        </button>
                                    </div>
                                    <pre class="bg-slate-900 p-4 overflow-x-auto"><code class="text-sm font-mono text-slate-300">{{ $section['code']['example'] }}</code></pre>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-12 sm:py-16 bg-slate-50 border-t border-slate-200">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-10 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                    <div>
                        <h2 class="text-xl font-display text-slate-900">{{ $guide['cta'] }}</h2>
                        <p class="mt-2 text-slate-600">Notre equipe est disponible pour vous accompagner.</p>
                    </div>
                    <a href="{{ route('contact.create') }}" class="btn-primary whitespace-nowrap">
                        {{ __('portal.documentation.guides.contact_cta') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Related Guides --}}
    @if(!empty($relatedGuides))
        <section class="py-12 sm:py-16">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-display text-slate-900 mb-8">Autres guides</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($relatedGuides as $related)
                        @php
                            $relColors = $colorMap[$related['color'] ?? 'blue'] ?? $colorMap['blue'];
                        @endphp
                        <a href="{{ route('documentation.show', $related['slug']) }}" class="group block bg-white rounded-xl border border-slate-200 p-6 hover:border-slate-300 hover:shadow-md transition-all">
                            <div class="w-10 h-10 rounded-lg {{ $relColors['bg'] }} flex items-center justify-center mb-4">
                                <x-dynamic-icon :name="$related['icon'] ?? 'document'" class="w-5 h-5 {{ $relColors['icon'] }}" />
                            </div>
                            <h3 class="font-semibold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $related['title'] }}</h3>
                            <p class="mt-2 text-sm text-slate-600 line-clamp-2">{{ $related['intro'] }}</p>
                            <div class="mt-4 flex items-center gap-2 text-sm {{ $relColors['text'] }}">
                                <span>Consulter</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
