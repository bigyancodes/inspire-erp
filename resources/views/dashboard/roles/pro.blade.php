<div class="space-y-6">
    <!-- PRO Sourcing & Performance Banner -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[10px] uppercase font-bold text-indigo-600 tracking-wider">Candidate Recruitment &amp; Field Sourcing</span>
                <h3 class="text-base font-bold text-slate-900 mt-1">PRO Field Sourcing Workstation</h3>
                <p class="text-xs text-slate-500 mt-0.5">Real-time status of your referred candidates, interviews, and visa processing milestones.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('candidates.create') }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-xs">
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
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">My Sourced Candidates</p>
            <p class="text-2xl font-bold text-slate-900 mt-1.5">{{ $data['my_candidates_count'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Total assigned candidates</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Interview Selected</p>
            <p class="text-2xl font-bold text-sky-600 mt-1.5">{{ $data['my_selected_count'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Selected by foreign clients</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Visa Endorsement</p>
            <p class="text-2xl font-bold text-purple-600 mt-1.5">{{ $data['my_visa_count'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Visa applied / stamped</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Flight Deployed</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1.5">{{ $data['my_deployed_count'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Successfully departed</p>
        </div>
    </div>

    <!-- Main Grid: My Candidates & Open Demand Targets -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- My Candidates List -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900 tracking-wide">My Sourced Candidates</h3>
                <a href="{{ route('candidates.index', ['pro_id' => auth()->id()]) }}" class="text-xs font-semibold text-indigo-600 hover:underline">View All My Candidates &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($data['recent_candidates'] as $candidate)
                    <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                        <div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('candidates.show', $candidate) }}" class="text-xs font-bold text-slate-900 hover:text-indigo-600 transition">
                                    {{ $candidate->full_name }}
                                </a>
                                <span class="text-[10px] font-mono text-slate-600 bg-slate-100 border border-slate-200 px-1.5 py-0.5 rounded">{{ $candidate->candidate_code }}</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                Trade: <span class="text-slate-700 font-semibold">{{ $candidate->demandJob?->job_title ?? 'General' }}</span>
                                @if($candidate->demand)
                                    • {{ $candidate->demand->company?->name }}
                                @endif
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-[10px] bg-slate-100 text-slate-700 border border-slate-200 px-2 py-0.5 rounded uppercase font-mono font-medium">
                                {{ $candidate->status }}
                            </span>
                            <a href="{{ route('candidates.show', $candidate) }}" class="text-[11px] font-semibold text-indigo-600 hover:underline block mt-1">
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
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900 tracking-wide">Active Demands to Source For</h3>
                <a href="{{ route('demands.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline">Browse All &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($data['open_demands'] as $demand)
                    <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-slate-900">{{ $demand->title }}</span>
                                <span class="text-[10px] font-mono text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200 font-semibold">Lot #{{ $demand->lot_number }}</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                {{ $demand->company?->name }} • {{ $demand->country?->name ?? 'Overseas' }}
                            </p>
                            <div class="flex items-center gap-1.5 mt-1.5 flex-wrap">
                                @foreach($demand->demandJobs as $job)
                                    <span class="text-[10px] bg-slate-100 text-slate-700 border border-slate-200 px-1.5 py-0.5 rounded font-medium">{{ $job->job_title }} ({{ $job->quota }})</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-xs font-mono font-bold text-slate-900">{{ $demand->total_quota }} Target</span>
                            <a href="{{ route('demands.show', $demand) }}" class="text-[11px] font-semibold text-indigo-600 hover:underline block mt-1">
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
