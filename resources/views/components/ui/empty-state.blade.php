@props([
    'title' => 'No records found',
    'description' => 'Try adjusting your filters or create a new entry to get started.',
])

<div {{ $attributes->merge(['class' => 'bg-white border border-dashed border-slate-300 rounded-xl p-10 text-center']) }}>
    <h3 class="text-sm font-semibold text-slate-900">{{ $title }}</h3>
    <p class="mt-1 text-sm text-slate-500 max-w-md mx-auto">{{ $description }}</p>
    @if ($slot->isNotEmpty())
        <div class="mt-5 flex justify-center">
            {{ $slot }}
        </div>
    @endif
</div>
