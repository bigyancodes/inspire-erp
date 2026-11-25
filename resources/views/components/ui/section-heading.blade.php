@props([
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 pb-3 border-b border-slate-200']) }}>
    <div>
        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-800">{{ $title }}</h2>
        @if ($description)
            <p class="mt-0.5 text-xs text-slate-500">{{ $description }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="flex items-center gap-2">{{ $slot }}</div>
    @endif
</div>
