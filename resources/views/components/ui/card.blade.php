@props([
    'title' => null,
    'subtitle' => null,
    'padded' => true,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden']) }}>
    @if ($title || isset($header))
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-4">
            <div>
                @if ($title)
                    <h2 class="text-base font-semibold text-slate-900">{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p class="text-xs text-slate-500 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @if (isset($header))
                <div>{{ $header }}</div>
            @endif
        </div>
    @endif

    <div @class(['p-5' => $padded])>
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200">
            {{ $footer }}
        </div>
    @endif
</div>
