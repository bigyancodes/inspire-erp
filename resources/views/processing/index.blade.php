<x-layouts.app title="Candidate Processing Pipeline — Medical, Visa & Deployment">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Deployment & Processing Pipeline</h1>
                <p class="text-xs text-slate-400 mt-0.5">End-to-end recruitment lifecycle tracker: Medical screening, MOL/Calling permit, Visa endorsement, FEIMS labour clearance, and Flight departure.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('documents.queue') }}"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700/80 px-3 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                    <svg class="w-4 h-4 mr-1.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Verification Queue
                </a>
            </div>
        </div>

        <!-- Metric Badges (5 Stage Pipeline) -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
            <!-- Stage 1: Medical -->
            <a href="{{ route('processing.index', ['stage' => 'medical']) }}"
                class="bg-slate-900/60 border {{ $stage === 'medical' ? 'border-sky-500 ring-1 ring-sky-500/40' : 'border-slate-800/80' }} hover:border-sky-500/60 rounded-2xl p-4 transition">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">1. Medical</p>
                    <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                </div>
                <p class="text-2xl font-bold text-sky-400 mt-1.5">{{ $stats['medical_pending'] }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Pending screening</p>
            </a>

            <!-- Stage 2: MOL -->
            <a href="{{ route('processing.index', ['stage' => 'mol']) }}"
                class="bg-slate-900/60 border {{ $stage === 'mol' ? 'border-amber-500 ring-1 ring-amber-500/40' : 'border-slate-800/80' }} hover:border-amber-500/60 rounded-2xl p-4 transition">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">2. MOL / Calling</p>
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                </div>
                <p class="text-2xl font-bold text-amber-400 mt-1.5">{{ $stats['mol_in_progress'] }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Permits active</p>
            </a>

            <!-- Stage 3: Visa -->
            <a href="{{ route('processing.index', ['stage' => 'visa']) }}"
                class="bg-slate-900/60 border {{ $stage === 'visa' ? 'border-purple-500 ring-1 ring-purple-500/40' : 'border-slate-800/80' }} hover:border-purple-500/60 rounded-2xl p-4 transition">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">3. Visa Endorsement</p>
                    <span class="w-2 h-2 rounded-full bg-purple-400"></span>
                </div>
                <p class="text-2xl font-bold text-purple-400 mt-1.5">{{ $stats['visa_processing'] }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Fit & in process</p>
            </a>

            <!-- Stage 4: Labour / FEIMS -->
            <a href="{{ route('processing.index', ['stage' => 'labour']) }}"
                class="bg-slate-900/60 border {{ $stage === 'labour' ? 'border-teal-500 ring-1 ring-teal-500/40' : 'border-slate-800/80' }} hover:border-teal-500/60 rounded-2xl p-4 transition">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">4. FEIMS Labour</p>
                    <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                </div>
                <p class="text-2xl font-bold text-teal-400 mt-1.5">{{ $stats['labour_pending'] }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Visa ready / queue</p>
            </a>

            <!-- Stage 5: Ready / Deployed -->
            <a href="{{ route('processing.index', ['stage' => 'deployment']) }}"
                class="bg-slate-900/60 border {{ $stage === 'deployment' ? 'border-emerald-500 ring-1 ring-emerald-500/40' : 'border-slate-800/80' }} hover:border-emerald-500/60 rounded-2xl p-4 transition">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">5. Deployed</p>
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                </div>
                <p class="text-2xl font-bold text-emerald-400 mt-1.5">{{ $stats['ready_or_deployed'] }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Ticketed & departed</p>
            </a>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
            <form method="GET" action="{{ route('processing.index') }}" class="grid grid-cols-1 sm:grid-cols-6 gap-3">
                <div class="sm:col-span-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Candidate Name, Passport #, Code..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <select name="stage" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-300 focus:outline-none focus:border-indigo-500">
                        <option value="all" {{ $stage === 'all' ? 'selected' : '' }}>All Active Stages</option>
                        <option value="medical" {{ $stage === 'medical' ? 'selected' : '' }}>1. Medical Screening</option>
                        <option value="mol" {{ $stage === 'mol' ? 'selected' : '' }}>2. MOL / Calling Permit</option>
                        <option value="visa" {{ $stage === 'visa' ? 'selected' : '' }}>3. Visa Processing</option>
                        <option value="labour" {{ $stage === 'labour' ? 'selected' : '' }}>4. FEIMS Labour Clearance</option>
                        <option value="deployment" {{ $stage === 'deployment' ? 'selected' : '' }}>5. Ticketing & Deployment</option>
                        <option value="completed" {{ $stage === 'completed' ? 'selected' : '' }}>6. Completed / Departed</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <select name="demand_id" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-300 focus:outline-none focus:border-indigo-500">
                        <option value="">All Approved Demands & Lots</option>
                        @foreach($demands as $demand)
                            <option value="{{ $demand->id }}" {{ request('demand_id') == $demand->id ? 'selected' : '' }}>
                                Lot: {{ $demand->lot_number }} — {{ $demand->company->name }} ({{ $demand->company->country->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center space-x-2">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl py-2 px-3 text-xs font-semibold transition text-center shadow-md shadow-indigo-600/20">
                        Filter
                    </button>
                    @if(request()->anyFilled(['q', 'demand_id']) || request('stage', 'all') !== 'all')
                        <a href="{{ route('processing.index') }}"
                            class="bg-rose-950/40 hover:bg-rose-900/60 text-rose-400 border border-rose-800/40 rounded-xl py-2 px-3 text-xs font-semibold transition text-center" title="Reset Filters">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Pipeline Candidates Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300 border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 bg-slate-950/50 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                            <th class="py-3.5 px-4">Candidate Profile</th>
                            <th class="py-3.5 px-4">Allocated Demand & Lot</th>
                            <th class="py-3.5 px-4 text-center">Pipeline Progress</th>
                            <th class="py-3.5 px-4">Stage Statuses</th>
                            <th class="py-3.5 px-4">Active Stage</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($candidates as $candidate)
                            @php
                                $proc = $candidate->processing ?? new \App\Models\CandidateProcessing([
                                    'candidate_id' => $candidate->id,
                                    'current_stage' => \App\Models\CandidateProcessing::STAGE_MEDICAL,
                                    'medical_status' => $candidate->medical_status ?? 'pending',
                                    'mol_status' => 'pending',
                                    'visa_status' => 'pending',
                                    'labour_status' => 'pending',
                                    'deployment_status' => 'pending',
                                ]);
                                $progress = $proc->overall_progress_percent ?? 0;
                            @endphp
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <!-- Candidate Profile -->
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-9 h-9 rounded-xl bg-slate-800 border border-slate-700/80 flex items-center justify-center font-bold text-slate-300 uppercase shrink-0">
                                            {{ substr($candidate->first_name, 0, 1) }}{{ substr($candidate->last_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('candidates.show', $candidate) }}" class="font-bold text-white hover:text-indigo-400 transition">
                                                {{ $candidate->full_name }}
                                            </a>
                                            <div class="flex items-center space-x-2 mt-0.5 text-[11px] text-slate-400">
                                                <span class="font-mono text-slate-300">{{ $candidate->candidate_code }}</span>
                                                <span>•</span>
                                                <span class="font-mono text-amber-300/90 font-medium">{{ $candidate->passport_number }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Allocated Demand -->
                                <td class="py-3.5 px-4">
                                    @if($candidate->demand)
                                        <div>
                                            <a href="{{ route('demands.show', $candidate->demand) }}" class="font-medium text-slate-200 hover:text-indigo-300 transition">
                                                {{ $candidate->demand->company->name ?? 'N/A' }}
                                            </a>
                                            <div class="flex items-center space-x-2 mt-0.5 text-[11px] text-slate-400">
                                                <span class="bg-indigo-950/60 border border-indigo-800/60 text-indigo-300 px-1.5 py-0.2 rounded font-mono font-bold">
                                                    Lot: {{ $candidate->demand->lot_number }}
                                                </span>
                                                <span>{{ $candidate->demandJob->jobCategory->name ?? 'General' }}</span>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-slate-500 italic">No Demand Assigned</span>
                                    @endif
                                </td>

                                <!-- Overall Progress -->
                                <td class="py-3.5 px-4 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <div class="flex items-center space-x-2">
                                            <div class="w-20 bg-slate-800 rounded-full h-2 overflow-hidden border border-slate-700/60">
                                                <div class="h-full rounded-full transition-all duration-500 {{ $progress >= 100 ? 'bg-emerald-500' : ($progress >= 60 ? 'bg-indigo-500' : ($progress >= 20 ? 'bg-sky-500' : 'bg-slate-600')) }}"
                                                    style="width: {{ $progress }}%"></div>
                                            </div>
                                            <span class="font-mono text-[11px] font-bold {{ $progress >= 100 ? 'text-emerald-400' : 'text-slate-300' }}">
                                                {{ $progress }}%
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Stage Status Badges -->
                                <td class="py-3.5 px-4">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <!-- Medical -->
                                        @if($proc->medical_status === 'fit')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-950/60 border border-emerald-800/60 text-emerald-300" title="Medical: Fit">
                                                Med: Fit
                                            </span>
                                        @elseif($proc->medical_status === 'unfit')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-950/60 border border-rose-800/60 text-rose-300" title="Medical: Unfit">
                                                Med: Unfit
                                            </span>
                                        @else
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-800 text-slate-400" title="Medical: Pending">
                                                Med: Pend
                                            </span>
                                        @endif

                                        <!-- MOL -->
                                        @if($proc->mol_status === 'approved')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-950/60 border border-emerald-800/60 text-emerald-300" title="MOL: Approved">
                                                MOL: OK
                                            </span>
                                        @elseif($proc->mol_status === 'rejected')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-950/60 border border-rose-800/60 text-rose-300" title="MOL: Rejected">
                                                MOL: Rej
                                            </span>
                                        @else
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-800 text-slate-400" title="MOL: Pending">
                                                MOL: Pend
                                            </span>
                                        @endif

                                        <!-- Visa -->
                                        @if($proc->visa_status === 'received')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-purple-950/60 border border-purple-800/60 text-purple-300" title="Visa: Received">
                                                Visa: Recv
                                            </span>
                                        @elseif($proc->visa_status === 'applied')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-sky-950/60 border border-sky-800/60 text-sky-300" title="Visa: Applied">
                                                Visa: App
                                            </span>
                                        @elseif($proc->visa_status === 'rejected')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-950/60 border border-rose-800/60 text-rose-300" title="Visa: Rejected">
                                                Visa: Rej
                                            </span>
                                        @else
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-800 text-slate-400" title="Visa: Pending">
                                                Visa: Pend
                                            </span>
                                        @endif

                                        <!-- Labour -->
                                        @if($proc->labour_status === 'approved')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-teal-950/60 border border-teal-800/60 text-teal-300" title="Labour: Approved">
                                                FEIMS: OK
                                            </span>
                                        @elseif($proc->labour_status === 'rejected')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-950/60 border border-rose-800/60 text-rose-300" title="Labour: Rejected">
                                                FEIMS: Rej
                                            </span>
                                        @else
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-800 text-slate-400" title="Labour: Pending">
                                                FEIMS: Pend
                                            </span>
                                        @endif

                                        <!-- Deployment -->
                                        @if($proc->deployment_status === 'departed')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-950/60 border border-emerald-800/60 text-emerald-300" title="Flight: Departed">
                                                Departed
                                            </span>
                                        @elseif($proc->deployment_status === 'ticket_issued')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-indigo-950/60 border border-indigo-800/60 text-indigo-300" title="Flight: Ticket Issued">
                                                Ticketed
                                            </span>
                                        @else
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-800 text-slate-400" title="Flight: Pending">
                                                Dep: Pend
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Current Active Stage -->
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                        {{ $proc->current_stage === 'completed' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' :
                                           ($proc->current_stage === 'deployment' ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20' :
                                           ($proc->current_stage === 'labour' ? 'bg-teal-500/10 text-teal-400 border border-teal-500/20' :
                                           ($proc->current_stage === 'visa' ? 'bg-purple-500/10 text-purple-400 border border-purple-500/20' :
                                           ($proc->current_stage === 'mol' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'bg-sky-500/10 text-sky-400 border border-sky-500/20')))) }}">
                                        {{ \App\Models\CandidateProcessing::STAGES[$proc->current_stage] ?? ucfirst($proc->current_stage) }}
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('processing.show', $candidate) }}"
                                        class="inline-flex items-center bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white border border-indigo-500/30 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                                        <span>Manage Pipeline</span>
                                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-500">
                                    <div class="max-w-sm mx-auto space-y-3">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center mx-auto text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-300">No candidates found in processing</p>
                                        <p class="text-xs text-slate-500">Candidates assigned to an active Employer Demand will automatically appear here for end-to-end milestone processing.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($candidates->hasPages())
                <div class="p-4 border-t border-slate-800 bg-slate-950/30">
                    {{ $candidates->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
