@props([
    'for' => null,
    'value' => null,
    'required' => false,
])

<label @if ($for) for="{{ $for }}" @endif {{ $attributes->merge(['class' => 'block text-xs font-semibold text-slate-700 mb-1.5']) }}>
    {{ $value ?? $slot }}
    @if ($required)
        <span class="text-rose-600" aria-hidden="true">*</span>
    @endif
</label>
