@props(['items'])

<nav aria-label="Fil d'ariane" class="text-sm text-slate-600">
    <ol class="flex flex-wrap items-center gap-2">
        @foreach ($items as $index => $item)
            <li class="flex items-center gap-2">
                @if ($index > 0)
                    <span class="text-slate-400">/</span>
                @endif
                @if (isset($item['url']))
                    <a href="{{ $item['url'] }}" class="hover:text-ceeac-blue">{{ $item['label'] }}</a>
                @else
                    <span class="text-slate-500">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
