@php
    $states = collect();

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('countries')) {
            $states = \App\Models\Country::query()
                ->ceeacMembers()
                ->active()
                ->orderBy('name')
                ->get(['name', 'slug']);
        }
    } catch (\Throwable $exception) {
        $states = collect();
    }
@endphp

<footer class="bg-white border-t border-slate-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid gap-10 lg:grid-cols-4">
            <div class="space-y-4">
                <img src="{{ asset('images/logo-ceeac.png') }}" alt="CEEAC" class="h-10 w-auto" loading="lazy">
                <p class="text-sm text-slate-600">
                    {{ __('portal.footer.mission') }}
                </p>
            </div>

            <div class="space-y-3">
                <p class="text-sm font-semibold text-slate-900">{{ __('portal.footer.contact') }}</p>
                <p class="text-sm text-slate-600">Boulevard de la Nation, Libreville</p>
                <p class="text-sm text-slate-600">contact@sir-gre-ac.org</p>
                <p class="text-sm text-slate-600">+241 11 00 00 00</p>
            </div>

            <div class="space-y-3">
                <p class="text-sm font-semibold text-slate-900">{{ __('portal.footer.links') }}</p>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li><a class="hover:text-ceeac-blue" href="{{ route('legal') }}">{{ __('portal.footer.legal') }}</a></li>
                    <li><a class="hover:text-ceeac-blue" href="{{ route('privacy') }}">{{ __('portal.footer.privacy') }}</a></li>
                    <li><a class="hover:text-ceeac-blue" href="{{ route('accessibility') }}">{{ __('portal.footer.accessibility') }}</a></li>
                    <li><a class="hover:text-ceeac-blue" href="{{ route('contact.create') }}">{{ __('portal.footer.contact_link') }}</a></li>
                </ul>
            </div>

            <div class="space-y-3">
                <p class="text-sm font-semibold text-slate-900">{{ __('portal.footer.states') }}</p>
                <div class="flex flex-wrap gap-2">
                    @foreach ($states as $state)
                        <a href="{{ route('states.show', ['slug' => $state->slug ?: \Illuminate\Support\Str::slug($state->name)]) }}" class="badge-soft hover:bg-slate-200 transition">
                            {{ $state->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} CEEAC - SIR-GRE-AC.</p>
            <div class="flex items-center gap-3">
                <span>{{ __('portal.footer.accessibility_status') }}</span>
                <span class="badge-cta">{{ __('portal.footer.accessibility_level') }}</span>
            </div>
        </div>
    </div>
</footer>
