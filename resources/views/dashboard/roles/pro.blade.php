<div class="space-y-6">
    <!-- Commission Earning Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950/50 to-slate-900 border border-indigo-500/30 rounded-2xl p-5 shadow-lg shadow-indigo-500/5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[10px] uppercase font-bold text-indigo-400 tracking-wider">Referral Performance &amp; Compensation</span>
                <h3 class="text-base font-bold text-white mt-1">PRO Referral Sourcing Portfolio</h3>
                <p class="text-xs text-slate-400 mt-0.5">Real-time status of your referred candidates and earned referral commissions.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('accounts.commissions.index') }}"
                    class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-md shadow-indigo-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    My Commissions Ledger &rarr;
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-4 pt-4 border-t border-indigo-500/20 text-xs">
            <div class="bg-slate-950/60 p-3 rounded-xl border border-slate-800">
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">Total Entitlement Earned</span>
                <p class="text-lg font-bold text-white font-mono mt-1">NPR {{ number_format($data['commissions_earned'], 2) }}</p>
                <span class="text-[10px] text-slate-500">Approved &amp; Paid commissions</span>
            </div>

            <div class="bg-slate-950/60 p-3 rounded-xl border border-slate-800">
                <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-wider block">Disbursed / Paid</span>
                <p class="text-lg font-bold text-emerald-400 font-mono mt-1">NPR {{ number_format($data['commissions_paid'], 2) }}</p>
                <span class="text-[10px] text-slate-500">Transferred to your account</span>
            </div>

            <div class="bg-slate-950/60 p-3 rounded-xl border border-slate-800">
                <span class="text-[10px] uppercase font-bold text-amber-400 tracking-wider block">Pending Approval</span>
                <p class="text-lg font-bold text-amber-400 font-mono mt-1">NPR {{ number_format($data['commissions_pending'], 2) }}</p>
                <span class="text-[10px] text-slate-500">Awaiting management audit</span>
            </div>
        </div>
    </div>

    <!-- Candidate Pipeline Metrics -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">My Sourced Candidates</p>
            <p class="text-2xl font-bold text-white mt-1.5">{{ $data['my_candidates_count'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Total assigned candidates</p>
        </div>

        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Interview Selected</p>
            <p class="text-2xl font-bold text-sky-400 mt-1.5">{{ $data['my_selected_count'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Selected by foreign clients</p>
        </div>

        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Visa Endorsement</p>
            <p class="text-2xl font-bold text-purple-400 mt-1.5">{{ $data['my_visa_count'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Visa applied / stamped</p>
        </div>

        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Flight Deployed</p>
            <p class="text-2xl font-bold text-emerald-400 mt-1.5">{{ $data['my_deployed_count'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Successfully departed</p>
        </div>
    </div>

    <!-- Main Grid: My Candidates & Open Demand Targets -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- My Candidates List -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-white tracking-wide">My Sourced Candidates</h3>
                <a href="{{ route('candidates.index', ['pro_id' => auth()->id()]) }}" class="text-xs text-indigo-400 hover:underline">View All My Candidates &rarr;</a>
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
                                Trade: <span class="text-slate-300">{{ $candidate->demandJob?->job_title ?? 'General' }}</span>
                                @if($candidate->demand)
                                    • {{ $candidate->demand->company?->name }}
                                @endif
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-[10px] bg-slate-800 text-slate-300 px-2 py-0.5 rounded uppercase font-mono">
                                {{ $candidate->status }}
                            </span>
                            <a href="{{ route('candidates.show', $candidate) }}" class="text-[11px] text-indigo-400 hover:underline block mt-1">
                                Dossier &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">You have no assigned candidates yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Open Demands to Target Sourcing -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-white tracking-wide">Target Quotas &amp; Active Demands</h3>
                <a href="{{ route('lots.search') }}" class="text-xs text-emerald-400 hover:underline">Search All Lots &rarr;</a>
            </div>

            <div class="divide-y divide-slate-800/80">
                @forelse($data['open_demands'] as $demand)
                    <div class="py-3 space-y-1.5 first:pt-0 last:pb-0">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <span class="font-mono text-xs font-bold text-emerald-400">Lot #{{ $demand->lot_number }}</span>
                                <span class="text-xs font-bold text-white">{{ $demand->company?->name }}</span>
                            </div>
                            <span class="text-[11px] text-slate-400 font-mono">{{ $demand->total_quota }} Quota</span>
                        </div>
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach($demand->demandJobs->take(3) as $job)
                                <span class="text-[10px] bg-slate-800 text-slate-300 px-2 py-0.5 rounded">
                                    {{ $job->job_title }} ({{ $job->currency }} {{ number_format($job->basic_salary) }})
                                </span>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No active demands open for sourcing.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
