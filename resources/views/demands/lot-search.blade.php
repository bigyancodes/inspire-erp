<x-layouts.app title="Lot Search & Vacancies — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        
        <!-- Header & Nav Tabs -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('demands.index') }}" class="hover:text-slate-200 transition">Demands</a>
                    <span>/</span>
                    <span class="text-slate-200">Lot Directory & Vacancies</span>
                </div>
                <h1 class="text-xl font-bold text-white tracking-tight flex items-center space-x-2">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Government Lot Pre-Approval Directory</span>
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">Quick search for government pre-approval Lot numbers, open employer quotas, and approved trade wages.</p>
            </div>
            @if(auth()->user()->hasRole(['superuser', 'head', 'pro']))
            <a href="{{ route('demands.create') }}"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Issue New Lot
            </a>
            @endif
        </div>

        <!-- Navigation Tabs -->
        @include('companies.partials.tabs')

        <!-- Big Search Banner -->
        <div class="bg-gradient-to-br from-slate-900 via-indigo-950/40 to-slate-900 border border-slate-800 rounded-3xl p-6 shadow-2xl relative overflow-hidden">
            <div class="relative z-10 max-w-3xl space-y-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                    Live Lot Search Tool
                </span>
                <h2 class="text-xl sm:text-2xl font-bold text-white">Find Active Overseas Lots & Quota Allocations</h2>
                <p class="text-xs text-slate-300">
                    Instantly query by government Lot number (e.g. 294812), trade category (e.g. Scaffolder, Mason, Nurse), or overseas employer.
                </p>

                <form method="GET" action="{{ route('lots.search') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-2">
                    <div class="sm:col-span-6">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Type Lot No, Trade (e.g. Electrician), or Employer..."
                            class="w-full bg-slate-950/90 border border-slate-700/80 rounded-xl px-4 py-2.5 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-emerald-500 shadow-inner">
                    </div>
                    <div class="sm:col-span-3">
                        <select name="job_category_id" class="w-full bg-slate-950/90 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-emerald-500">
                            <option value="">All Trade Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('job_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-3 flex space-x-2">
                        <select name="country_id" class="w-full bg-slate-950/90 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-emerald-500">
                            <option value="">All Countries</option>
                            @foreach($countries as $c)
                                <option value="{{ $c->id }}" {{ request('country_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->iso_code }})</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-semibold shadow-lg shadow-emerald-600/30 transition">
                            Search
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Lot Cards Grid -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">
                    Found {{ $demands->total() }} Lot {{ Str::plural('Record', $demands->total()) }}
                </p>
                @if(request()->hasAny(['q', 'job_category_id', 'country_id']))
                    <a href="{{ route('lots.search') }}" class="text-xs text-indigo-400 hover:text-indigo-300 transition">
                        Clear all filters
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse($demands as $demand)
                    <div class="bg-slate-900/60 border border-slate-800/80 hover:border-indigo-500/40 rounded-2xl p-5 shadow-xl transition flex flex-col justify-between space-y-4">
                        
                        <!-- Card Header -->
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-amber-500/10 text-amber-300 border border-amber-500/30 shadow-sm">
                                        Lot #{{ $demand->lot_number }}
                                    </span>
                                    <p class="text-[11px] font-mono text-slate-400 mt-1">{{ $demand->demand_code }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono bg-slate-800 text-indigo-300 border border-slate-700">
                                        {{ $demand->country?->iso_code }}
                                    </span>
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $demand->country?->name }}</p>
                                </div>
                            </div>

                            <h3 class="font-bold text-white text-sm mt-3 line-clamp-1 hover:text-indigo-400 transition">
                                <a href="{{ route('demands.show', $demand) }}">{{ $demand->title }}</a>
                            </h3>

                            <p class="text-xs text-slate-300 mt-1 flex items-center space-x-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span>{{ $demand->company?->name }}</span>
                            </p>
                        </div>

                        <!-- Trade Allocations & Salary Summary -->
                        <div class="space-y-2 border-t border-slate-800/80 pt-3">
                            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Approved Positions</p>
                            <div class="space-y-1.5">
                                @foreach($demand->demandJobs as $job)
                                    <div class="flex items-center justify-between text-xs bg-slate-950/60 border border-slate-800/60 rounded-xl px-3 py-1.5">
                                        <div>
                                            <p class="font-medium text-slate-200">{{ $job->job_title }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $job->category?->name }} ({{ $job->gender }})</p>
                                        </div>
                                        <div class="text-right font-mono">
                                            <p class="font-bold text-emerald-400 text-xs">{{ number_format($job->basic_salary, 0) }} {{ $demand->currency }}</p>
                                            <p class="text-[10px] text-indigo-400">{{ $job->quota }} quota</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="border-t border-slate-800/80 pt-3 flex items-center justify-between text-xs">
                            <div>
                                <span class="text-slate-400">Total Quota:</span>
                                <span class="font-bold text-white font-mono ml-1">{{ $demand->total_quota }}</span>
                            </div>
                            <a href="{{ route('demands.show', $demand) }}"
                                class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-800 hover:bg-slate-700 text-indigo-300 font-semibold transition">
                                View Dossier
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-slate-900/60 border border-slate-800/80 rounded-2xl p-12 text-center text-slate-500">
                        <svg class="w-12 h-12 mx-auto text-slate-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <p class="text-sm font-semibold text-slate-300">No active government lots matched your criteria</p>
                        <p class="text-xs text-slate-400 mt-1">Try broadening your trade keyword or resetting country filters.</p>
                    </div>
                @endforelse
            </div>

            @if($demands->hasPages())
                <div class="mt-6">
                    {{ $demands->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
