@props(['paginator'])

@if ($paginator->total() > 0)
    <div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-4 border-t border-slate-200 text-xs text-slate-500']) }}>
        <p>
            Showing <span class="font-semibold text-slate-800">{{ $paginator->firstItem() }}</span>
            to <span class="font-semibold text-slate-800">{{ $paginator->lastItem() }}</span>
            of <span class="font-semibold text-slate-800">{{ $paginator->total() }}</span> records
        </p>
        <div>
            {{ $paginator->links() }}
        </div>
    </div>
@endif
