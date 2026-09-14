<div class="space-y-6">
    <!-- Documentation Quick Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-gradient-to-r from-indigo-950/40 via-slate-900/60 to-slate-900/60 border border-indigo-500/20 rounded-2xl p-4">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-indigo-600/20 border border-indigo-500/30 flex items-center justify-center text-indigo-400 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-white">Documentation Operations Center</h3>
                <p class="text-xs text-slate-400">Register candidates via Smart Document Scanner, verify documents, and prepare files for visa/embassy.</p>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ route('candidates.create') }}"
                class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Register Candidate (Doc Scanner)
            </a>
            <a href="{{ route('documents.queue') }}"
                class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition">
                Verification Queue
            </a>
        </div>
    </div>

    <!-- Priority Alert for Document Verification Queue -->
    @if($data['pending_verification'] > 0)
        <div class="bg-amber-500/10 border border-amber-500/30 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-lg shadow-amber-500/5">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-amber-300">Action Required: Document Verification Queue</h4>
                    <p class="text-xs text-amber-200/80">
                        <span class="font-bold">{{ $data['pending_verification'] }} candidate documents</span> are waiting in the verification queue for authenticity check and audit verification.
                    </p>
                </div>
            </div>
            <a href="{{ route('documents.queue') }}"
                class="bg-amber-600 hover:bg-amber-500 text-white font-semibold px-4 py-2 rounded-xl text-xs transition shrink-0 shadow-md shadow-amber-600/20 flex items-center">
                Open Verification Queue &rarr;
            </a>
        </div>
    @endif

    <!-- Documentation Compliance & Queue Bar -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('documents.queue') }}"
            class="bg-slate-900/60 border border-slate-800/80 hover:border-amber-500/50 rounded-2xl p-4 transition shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Pending Doc Verification</p>
                <p class="text-2xl font-bold text-amber-400 mt-1">{{ $data['pending_verification'] }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Documents awaiting compliance review</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
        </a>

        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Expiring Passports (6 Mos)</p>
                <p class="text-2xl font-bold text-rose-400 mt-1">{{ $data['expiring_passports'] }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Require renewal before visa</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <a href="{{ route('processing.index') }}"
            class="bg-slate-900/60 border border-slate-800/80 hover:border-indigo-500/50 rounded-2xl p-4 transition shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Passport Custody Tracking</p>
                <p class="text-xs font-semibold text-indigo-400 mt-1">Live Movement Log &rarr;</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Physical passport custodian desk</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        </a>
    </div>

    <!-- 5-Stage Processing Pipeline Progress Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <!-- Stage 1: Medical -->
        <a href="{{ route('processing.index', ['stage' => 'medical']) }}"
            class="bg-slate-900/60 border border-slate-800/80 hover:border-sky-500/50 rounded-2xl p-4 transition shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">1. Medical</p>
                <span class="w-2 h-2 rounded-full bg-sky-400"></span>
            </div>
            <p class="text-2xl font-bold text-sky-400 mt-2">{{ $data['medical_pending'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Pending clinic fit</p>
        </a>

        <!-- Stage 2: MOL -->
        <a href="{{ route('processing.index', ['stage' => 'mol']) }}"
            class="bg-slate-900/60 border border-slate-800/80 hover:border-amber-500/50 rounded-2xl p-4 transition shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">2. MOL / Calling</p>
                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
            </div>
            <p class="text-2xl font-bold text-amber-400 mt-2">{{ $data['mol_in_progress'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Permits active</p>
        </a>

        <!-- Stage 3: Visa -->
        <a href="{{ route('processing.index', ['stage' => 'visa']) }}"
            class="bg-slate-900/60 border border-slate-800/80 hover:border-purple-500/50 rounded-2xl p-4 transition shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">3. Visa Endorsement</p>
                <span class="w-2 h-2 rounded-full bg-purple-400"></span>
            </div>
            <p class="text-2xl font-bold text-purple-400 mt-2">{{ $data['visa_processing'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Fit &amp; in process</p>
        </a>

        <!-- Stage 4: Labour -->
        <a href="{{ route('processing.index', ['stage' => 'labour']) }}"
            class="bg-slate-900/60 border border-slate-800/80 hover:border-teal-500/50 rounded-2xl p-4 transition shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">4. FEIMS Labour</p>
                <span class="w-2 h-2 rounded-full bg-teal-400"></span>
            </div>
            <p class="text-2xl font-bold text-teal-400 mt-2">{{ $data['labour_pending'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Visa ready / queue</p>
        </a>

        <!-- Stage 5: Ready / Deployed -->
        <a href="{{ route('processing.index', ['stage' => 'deployment']) }}"
            class="bg-slate-900/60 border border-slate-800/80 hover:border-emerald-500/50 rounded-2xl p-4 transition shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">5. Deployed</p>
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
            </div>
            <p class="text-2xl font-bold text-emerald-400 mt-2">{{ $data['ready_deployed'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Ticketed / departed</p>
        </a>
    </div>

    <!-- Main Grid: Queue Priority Items & Passport Custody Log -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Queue Priority Items -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    <h3 class="text-sm font-bold text-white tracking-wide">Document Verification Priority</h3>
                </div>
                <a href="{{ route('documents.queue') }}" class="text-xs text-indigo-400 hover:underline">Full Queue ({{ $data['pending_verification'] }}) &rarr;</a>
            </div>

            <div class="divide-y divide-slate-800/80">
                @forelse($data['priority_queue'] as $doc)
                    <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="font-medium text-xs text-white">{{ $doc->documentType?->name }}</span>
                                <span class="text-[10px] font-mono text-slate-400 bg-slate-800 px-1.5 py-0.5 rounded">{{ $doc->candidate?->candidate_code }}</span>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-0.5">
                                Candidate: <span class="text-slate-300 font-semibold">{{ $doc->candidate?->full_name }}</span>
                                • Uploaded: {{ $doc->uploaded_at?->diffForHumans() }}
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <a href="{{ route('candidates.documents.index', $doc->candidate_id) }}"
                                class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-2.5 py-1 rounded-lg text-xs font-semibold transition">
                                Inspect &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No documents currently pending verification.</p>
                @endforelse
            </div>
        </div>

        <!-- Passport Custody Movement History -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                    <h3 class="text-sm font-bold text-white tracking-wide">Recent Passport Custody Movements</h3>
                </div>
                <span class="text-[11px] text-slate-400 font-mono">Physical Log</span>
            </div>

            <div class="divide-y divide-slate-800/80">
                @forelse($data['recent_movements'] as $movement)
                    <div class="py-3 space-y-1 first:pt-0 last:pb-0">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-white">{{ $movement->candidate?->full_name }}</span>
                            <span class="font-mono text-[10px] text-slate-500">{{ $movement->movement_date?->format('M d, H:i') }}</span>
                        </div>
                        <div class="flex items-center space-x-2 text-[11px] text-slate-300">
                            <span class="font-semibold text-slate-400">{{ $movement->from_location }}</span>
                            <span class="text-indigo-400">&rarr;</span>
                            <span class="font-semibold text-emerald-400">{{ $movement->to_location }}</span>
                            <span class="text-slate-500">• {{ $movement->purpose }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No passport movement entries logged yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
