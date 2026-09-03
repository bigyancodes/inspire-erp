<div class="border-b border-slate-800/80 mb-6">
    <nav class="flex space-x-2 sm:space-x-4 overflow-x-auto pb-1 text-xs font-medium scrollbar-none">
        <a href="{{ route('superuser.countries.index') }}"
            class="flex items-center space-x-2 px-3.5 py-2.5 rounded-xl transition border {{ request()->routeIs('superuser.countries.*') ? 'bg-indigo-600/10 text-indigo-300 border-indigo-500/30 font-semibold' : 'text-slate-400 border-transparent hover:text-slate-200 hover:bg-slate-900/60' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Countries</span>
            <span class="text-[10px] bg-slate-800/80 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ \App\Models\Country::count() }}</span>
        </a>

        <a href="{{ route('superuser.jobs.index') }}"
            class="flex items-center space-x-2 px-3.5 py-2.5 rounded-xl transition border {{ request()->routeIs('superuser.jobs.*') ? 'bg-indigo-600/10 text-indigo-300 border-indigo-500/30 font-semibold' : 'text-slate-400 border-transparent hover:text-slate-200 hover:bg-slate-900/60' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <span>Job Trades</span>
            <span class="text-[10px] bg-slate-800/80 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ \App\Models\JobCategory::count() }}</span>
        </a>

        <a href="{{ route('superuser.document-types.index') }}"
            class="flex items-center space-x-2 px-3.5 py-2.5 rounded-xl transition border {{ request()->routeIs('superuser.document-types.*') ? 'bg-indigo-600/10 text-indigo-300 border-indigo-500/30 font-semibold' : 'text-slate-400 border-transparent hover:text-slate-200 hover:bg-slate-900/60' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>Document Types</span>
            <span class="text-[10px] bg-slate-800/80 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ \App\Models\DocumentType::count() }}</span>
        </a>

        <a href="{{ route('superuser.expense-categories.index') }}"
            class="flex items-center space-x-2 px-3.5 py-2.5 rounded-xl transition border {{ request()->routeIs('superuser.expense-categories.*') ? 'bg-indigo-600/10 text-indigo-300 border-indigo-500/30 font-semibold' : 'text-slate-400 border-transparent hover:text-slate-200 hover:bg-slate-900/60' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Expense Categories</span>
            <span class="text-[10px] bg-slate-800/80 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ \App\Models\ExpenseCategory::count() }}</span>
        </a>
    </nav>
</div>
