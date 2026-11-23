@props(['field'])

@error($field)
    <p {{ $attributes->merge(['class' => 'mt-1 text-xs font-medium text-rose-600']) }} role="alert">
        {{ $message }}
    </p>
@enderror
