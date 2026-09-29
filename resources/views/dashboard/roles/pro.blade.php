<div class="space-y-6">
    <!-- PRO Sourcing & Performance Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950/50 to-slate-900 border border-indigo-500/30 rounded-2xl p-5 shadow-lg shadow-indigo-500/5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[10px] uppercase font-bold text-indigo-400 tracking-wider">Candidate Recruitment &amp; Field Sourcing</span>
                <h3 class="text-base font-bold text-white mt-1">PRO Field Sourcing Workstation</h3>
                <p class="text-xs text-slate-400 mt-0.5">Real-time status of your referred candidates, interviews, and visa processing milestones.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('candidates.create') }}"
                    class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-md shadow-indigo-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Register New Candidate
                </a>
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
                    <p class="text-xs text-slate-500 py-6 text-center">No candidates assigned to your PRO profile yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Open Demands & Targets -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-white tracking-wide">Active Demands to Source For</h3>
                <a href="{{ route('demands.index') }}" class="text-xs text-emerald-400 hover:underline">Browse All &rarr;</a>
            </div>

            <div class="divide-y divide-slate-800/80">
                @forelse($data['open_demands'] as $demand)
                    <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-white">{{ $demand->title }}</span>
                                <span class="text-[10px] font-mono text-emerald-400 bg-emerald-500/10 px-1.5 py-0.5 rounded border border-emerald-500/20">Lot #{{ $demand->lot_number }}</span>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-0.5">
                                {{ $demand->company?->name }} • {{ $demand->country?->name ?? 'Overseas' }}
                            </p>
                            <div class="flex items-center gap-1.5 mt-1.5 flex-wrap">
                                @foreach($demand->demandJobs as $job)
                                    <span class="text-[10px] bg-slate-800 text-slate-300 px-1.5 py-0.5 rounded">{{ $job->job_title }} ({{ $job->quota }})</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-xs font-mono font-bold text-white">{{ $demand->total_quota }} Target</span>
                            <a href="{{ route('demands.show', $demand) }}" class="text-[11px] text-slate-400 hover:text-white block mt-1">
                                View Lot &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No active demands open at this time.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
