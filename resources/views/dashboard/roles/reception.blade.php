<div class="space-y-6">
    <!-- Quick Actions -->
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('candidates.create') }}"
            class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-2.5 rounded-xl text-xs transition shadow-lg shadow-indigo-600/20 flex items-center">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            Register Walk-in Candidate
        </a>

        <a href="{{ route('candidates.check-passport') }}"
            class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700/80 px-4 py-2.5 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
            <svg class="w-4 h-4 mr-1.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            Check Passport Duplicate
        </a>

        <a href="{{ route('accounts.payments.create') }}"
            class="bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-300 border border-emerald-500/30 px-4 py-2.5 rounded-xl text-xs font-semibold transition flex items-center">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Issue Front-desk Receipt
        </a>
    </div>

    <!-- KPI Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Registered Today -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">{{ "Today's Registrations" }}</p>
                <div class="w-8 h-8 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white mt-2">{{ $data['registered_today'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Walk-ins logged today</p>
        </div>

        <!-- Total Candidates -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Candidate Registry</p>
                <div class="w-8 h-8 rounded-xl bg-slate-800 border border-slate-700/60 flex items-center justify-center text-slate-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white mt-2">{{ $data['total_candidates'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Total active registrations</p>
        </div>

        <!-- Pending Medicals -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Pending Medicals</p>
                <div class="w-8 h-8 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-amber-400 mt-2">{{ $data['pending_medicals'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Awaiting clinic screening</p>
        </div>

        <!-- Receipts Today -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Collections Today</p>
                <div class="w-8 h-8 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-emerald-400 mt-2">NPR {{ number_format($data['payments_today'], 2) }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Front-desk cash &amp; advances</p>
        </div>
    </div>

    <!-- Main Grid: Recent Registrations & Active Demand Directory -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Candidates -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-white tracking-wide">Recent Candidate Registrations</h3>
                <a href="{{ route('candidates.index') }}" class="text-xs text-indigo-400 hover:underline">View All Candidates &rarr;</a>
            </div>

            <div class="divide-y divide-slate-800/80">
                @forelse($data['recent_candidates'] as $candidate)
                    <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                        <div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('candidates.show', $candidate) }}" class="text-xs font-bold text-white hover:text-indigo-400 transition">
                                    {{ $candidate->full_name }}
                                </a>
                                <span class="text-[10px] font-mono text-slate-400 bg-slate-800 px-1.5 py-0.5 rounded">{{ $candidate->candidate_code }}</span>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-0.5">
                                Passport: <span class="font-mono text-slate-300">{{ $candidate->passport_number }}</span>
                                @if($candidate->demand)
                                    • For: <span class="text-slate-300">{{ $candidate->demand->company?->name }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-[10px] bg-slate-800 text-slate-300 px-2 py-0.5 rounded uppercase font-mono">
                                {{ $candidate->status }}
                            </span>
                            <a href="{{ route('candidates.show', $candidate) }}" class="text-[11px] text-indigo-400 hover:underline block mt-1">
                                Profile &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No recent candidate registrations.</p>
                @endforelse
            </div>
        </div>

        <!-- Live Active Lot Directory -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-white tracking-wide">Active Demands &amp; Open Quotas</h3>
                <a href="{{ route('lots.search') }}" class="text-xs text-emerald-400 hover:underline">Open Lot Search &rarr;</a>
            </div>

            <div class="divide-y divide-slate-800/80">
                @forelse($data['active_demands'] as $demand)
                    <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-emerald-400 font-mono">Lot #{{ $demand->lot_number }}</span>
                                <span class="text-xs text-white font-medium">{{ $demand->company?->name }}</span>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-0.5">
                                Destination: {{ $demand->country?->name ?? 'Overseas' }} • Approval: {{ $demand->demand_approval_date?->format('M d, Y') ?? 'Active' }}
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-xs font-mono font-bold text-white">{{ $demand->total_quota_required }} Positions</span>
                            <a href="{{ route('demands.show', $demand) }}" class="text-[11px] text-slate-400 hover:text-white block mt-0.5">
                                View Lot &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No active demands currently open.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
