<div class="border-b border-slate-800/80 mb-6">
    <nav class="flex space-x-2 sm:space-x-4 overflow-x-auto pb-1 text-xs font-medium scrollbar-none">
        <a href="{{ route('companies.index') }}"
            class="flex items-center space-x-2 px-3.5 py-2.5 rounded-xl transition border {{ request()->routeIs('companies.*') ? 'bg-indigo-600/10 text-indigo-300 border-indigo-500/30 font-semibold' : 'text-slate-400 border-transparent hover:text-slate-200 hover:bg-slate-900/60' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span>Companies (Employers)</span>
            <span class="text-[10px] bg-slate-800/80 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ \App\Models\Company::count() }}</span>
        </a>

        <a href="{{ route('demands.index') }}"
            class="flex items-center space-x-2 px-3.5 py-2.5 rounded-xl transition border {{ request()->routeIs('demands.index', 'demands.create', 'demands.edit', 'demands.show') ? 'bg-indigo-600/10 text-indigo-300 border-indigo-500/30 font-semibold' : 'text-slate-400 border-transparent hover:text-slate-200 hover:bg-slate-900/60' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>Demands & Quotas</span>
            <span class="text-[10px] bg-slate-800/80 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ \App\Models\Demand::count() }}</span>
        </a>

        <a href="{{ route('lots.search') }}"
            class="flex items-center space-x-2 px-3.5 py-2.5 rounded-xl transition border {{ request()->routeIs('lots.*') ? 'bg-indigo-600/10 text-indigo-300 border-indigo-500/30 font-semibold' : 'text-slate-400 border-transparent hover:text-slate-200 hover:bg-slate-900/60' }}">
            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <span class="text-emerald-300 font-medium">Lot Search & Vacancies</span>
            <span class="text-[10px] bg-emerald-500/20 text-emerald-300 px-1.5 py-0.5 rounded font-mono">{{ \App\Models\Demand::where('status', 'active')->count() }} active</span>
        </a>
    </nav>
</div>
