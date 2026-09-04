<x-layouts.app title="Demands & Lot Quotas — Overseas Recruitment">
    <div class="space-y-6 max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Demand Lots & Quotas</h1>
                <p class="text-xs text-slate-400 mt-0.5">Manage government-approved recruitment lots, trade allocations, basic wages, and worker quotas.</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('lots.search') }}"
                    class="inline-flex items-center px-3.5 py-2.5 rounded-xl text-xs font-semibold bg-emerald-600/20 text-emerald-300 hover:bg-emerald-600/30 border border-emerald-500/30 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Live Lot Search
                </a>
                @if(auth()->user()->hasRole(['superuser', 'head', 'pro']))
                <a href="{{ route('demands.create') }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Create Demand Lot
                </a>
                @endif
            </div>
        </div>

        <!-- Navigation Tabs -->
        @include('companies.partials.tabs')

        <!-- Overview Metric Badges -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Demands</p>
                <p class="text-2xl font-bold text-white mt-1">{{ \App\Models\Demand::count() }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Active Lot Numbers</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1">{{ \App\Models\Demand::where('status', 'active')->count() }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Approved Quotas</p>
                <p class="text-2xl font-bold text-indigo-400 mt-1">{{ \App\Models\Demand::where('status', 'active')->sum('total_quota') }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Active Trade Positions</p>
                <p class="text-2xl font-bold text-amber-400 mt-1">{{ \App\Models\DemandJob::where('status', 'active')->count() }}</p>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
            <form method="GET" action="{{ route('demands.index') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                <div class="sm:col-span-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by Lot Number, Demand Code, Project Title, or Trade..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <select name="company_id" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="">All Employers</option>
                        @foreach($companies as $comp)
                            <option value="{{ $comp->id }}" {{ request('company_id') == $comp->id ? 'selected' : '' }}>{{ $comp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="country_id" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="">All Countries</option>
                        @foreach($countries as $c)
                            <option value="{{ $c->id }}" {{ request('country_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center space-x-2">
                    <select name="status" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['q', 'company_id', 'country_id', 'status']))
                        <a href="{{ route('demands.index') }}" class="p-2 text-slate-400 hover:text-slate-200 text-xs">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Demands Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950/60 border-b border-slate-800/80 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Government Lot No.</th>
                            <th class="px-6 py-3.5">Employer & Destination</th>
                            <th class="px-6 py-3.5">Project / Trade Breakdown</th>
                            <th class="px-6 py-3.5">Quota</th>
                            <th class="px-6 py-3.5">Validity Dates</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-slate-300">
                        @forelse($demands as $demand)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="px-6 py-4">
                                    <div class="space-y-1">
                                        <div class="flex items-center space-x-1.5">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-mono font-bold bg-amber-500/10 text-amber-300 border border-amber-500/20">
                                                Lot #{{ $demand->lot_number }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] font-mono text-slate-400">{{ $demand->demand_code }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <a href="{{ route('companies.show', $demand->company) }}" class="font-semibold text-white hover:text-indigo-400 transition">
                                            {{ $demand->company?->name }}
                                        </a>
                                        <div class="flex items-center space-x-1.5 mt-0.5">
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-mono bg-slate-800 text-indigo-300 border border-slate-700">
                                                {{ $demand->country?->iso_code }}
                                            </span>
                                            <span class="text-slate-400 text-[11px]">{{ $demand->country?->name }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-slate-200">{{ $demand->title }}</p>
                                    <div class="flex flex-wrap gap-1 mt-1">
                                        @foreach($demand->demandJobs->take(3) as $job)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] bg-slate-800 text-slate-300 border border-slate-700">
                                                {{ $job->job_title }} ({{ $job->quota }})
                                            </span>
                                        @endforeach
                                        @if($demand->demandJobs->count() > 3)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] bg-slate-800/60 text-slate-400">
                                                +{{ $demand->demandJobs->count() - 3 }} more
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono">
                                    <span class="text-indigo-400 font-bold text-sm">{{ $demand->total_quota }}</span>
                                    <span class="text-slate-400 text-[11px]">workers</span>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Curr: {{ $demand->currency }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-400">
                                    @if($demand->expiry_date)
                                        <p class="font-mono text-[11px] {{ $demand->isExpired() ? 'text-rose-400 font-bold' : 'text-slate-300' }}">
                                            Exp: {{ $demand->expiry_date->format('M d, Y') }}
                                        </p>
                                    @else
                                        <p class="font-mono text-[11px] text-slate-500">No expiry</p>
                                    @endif
                                    @if($demand->approval_date)
                                        <p class="text-[10px] text-slate-400 font-mono">Appr: {{ $demand->approval_date->format('M d, Y') }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($demand->status === 'active')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            Active
                                        </span>
                                    @elseif($demand->status === 'completed')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                            Completed
                                        </span>
                                    @elseif($demand->status === 'expired')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                            Expired
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-800 text-slate-400 border border-slate-700">
                                            Cancelled
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-1.5 whitespace-nowrap">
                                    <a href="{{ route('demands.show', $demand) }}"
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs transition">
                                        Dossier
                                    </a>
                                    @if(auth()->user()->hasRole(['superuser', 'head', 'pro']))
                                    <a href="{{ route('demands.edit', $demand) }}"
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs transition">
                                        Edit
                                    </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                    <div class="max-w-sm mx-auto space-y-2">
                                        <svg class="w-10 h-10 mx-auto text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="text-sm font-semibold text-slate-400">No demand lots found</p>
                                        <p class="text-xs text-slate-500">Create a recruitment demand with government lot pre-approval to begin sourcing candidates.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($demands->hasPages())
                <div class="px-6 py-4 border-t border-slate-800/80">
                    {{ $demands->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
