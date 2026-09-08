<x-layouts.app title="{{ $candidate->full_name }} — Deployment Processing Dossier">
    <div class="space-y-6 max-w-7xl mx-auto" x-data="{ activeTab: '{{ $processing->current_stage === 'completed' ? 'deployment' : $processing->current_stage }}', passportModal: false }">
        <!-- Breadcrumb & Top Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center space-x-2 text-xs text-slate-400">
                <a href="{{ route('processing.index') }}" class="hover:text-white transition">Processing Pipeline</a>
                <span>/</span>
                <span class="text-slate-200">{{ $candidate->full_name }}</span>
                <span class="font-mono text-slate-500">({{ $candidate->candidate_code }})</span>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('candidates.show', $candidate) }}"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700/80 px-3 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                    <svg class="w-4 h-4 mr-1.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Candidate Profile
                </a>
                <a href="{{ route('processing.index') }}"
                    class="bg-slate-800/80 hover:bg-slate-700 text-slate-300 border border-slate-700/60 px-3 py-2 rounded-xl text-xs font-semibold transition flex items-center">
                    <svg class="w-4 h-4 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                    </svg>
                    Pipeline List
                </a>
            </div>
        </div>

        <!-- Candidate & Allocation Header Card -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-xl">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <!-- Candidate Info -->
                <div class="flex items-start sm:items-center space-x-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-600 to-indigo-800 border-2 border-indigo-400/40 flex items-center justify-center font-bold text-white text-lg uppercase shadow-lg shadow-indigo-500/20 shrink-0">
                        {{ substr($candidate->first_name, 0, 1) }}{{ substr($candidate->last_name, 0, 1) }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-xl font-bold text-white">{{ $candidate->full_name }}</h2>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider
                                {{ $processing->current_stage === 'completed' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' :
                                   ($processing->current_stage === 'deployment' ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' :
                                   ($processing->current_stage === 'labour' ? 'bg-teal-500/20 text-teal-300 border border-teal-500/30' :
                                   ($processing->current_stage === 'visa' ? 'bg-purple-500/20 text-purple-300 border border-purple-500/30' :
                                   ($processing->current_stage === 'mol' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/30' : 'bg-sky-500/20 text-sky-300 border border-sky-500/30')))) }}">
                                Stage: {{ \App\Models\CandidateProcessing::STAGES[$processing->current_stage] ?? ucfirst($processing->current_stage) }}
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-3 mt-1.5 text-xs text-slate-400">
                            <span>Code: <strong class="font-mono text-slate-200">{{ $candidate->candidate_code }}</strong></span>
                            <span>•</span>
                            <span>Passport: <strong class="font-mono text-amber-400">{{ $candidate->passport_number }}</strong></span>
                            <span>•</span>
                            <span>Phone: <strong class="text-slate-200">{{ $candidate->phone ?? 'N/A' }}</strong></span>
                            @if($candidate->pro)
                                <span>•</span>
                                <span>PRO: <strong class="text-indigo-300">{{ $candidate->pro->name }}</strong></span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Employer & Lot Assignment -->
                <div class="bg-slate-950/60 border border-slate-800 rounded-xl p-3.5 lg:min-w-[320px]">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Assigned Employer & Quota</p>
                    @if($candidate->demand)
                        <p class="text-sm font-bold text-white">{{ $candidate->demand->company->name }}</p>
                        <div class="flex items-center justify-between text-xs text-slate-400 mt-1">
                            <span class="text-indigo-400 font-medium">{{ $candidate->demandJob->jobCategory->name ?? 'General Worker' }}</span>
                            <span class="bg-slate-800 border border-slate-700 px-2 py-0.5 rounded font-mono font-bold text-slate-200">
                                Lot: {{ $candidate->demand->lot_number }}
                            </span>
                        </div>
                    @else
                        <p class="text-xs text-amber-400/90 italic">No demand allocation assigned.</p>
                    @endif
                </div>
            </div>

            <!-- Overall Milestone Progress Bar -->
            <div class="mt-6 pt-5 border-t border-slate-800/80">
                <div class="flex items-center justify-between text-xs mb-2">
                    <span class="font-semibold text-slate-300">Deployment Pipeline Milestone Progress</span>
                    <span class="font-mono font-bold {{ $processing->overall_progress_percent >= 100 ? 'text-emerald-400' : 'text-indigo-400' }}">
                        {{ $processing->overall_progress_percent }}% Completed
                    </span>
                </div>
                <div class="w-full bg-slate-800 rounded-full h-2.5 overflow-hidden border border-slate-700/60">
                    <div class="h-full rounded-full transition-all duration-500 {{ $processing->overall_progress_percent >= 100 ? 'bg-gradient-to-r from-emerald-500 to-teal-400' : 'bg-gradient-to-r from-indigo-500 to-purple-500' }}"
                        style="width: {{ $processing->overall_progress_percent }}%"></div>
                </div>
            </div>
        </div>

        <!-- 5-Stage Visual Stepper Navigation -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            <!-- 1. Medical -->
            <button type="button" @click="activeTab = 'medical'"
                class="p-3.5 rounded-2xl border text-left transition relative"
                :class="activeTab === 'medical' ? 'bg-sky-950/40 border-sky-500 ring-1 ring-sky-500/50 text-white' : 'bg-slate-900/60 border-slate-800/80 text-slate-400 hover:border-slate-700'">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider font-mono">Stage 1</span>
                    @if($processing->is_medical_fit)
                        <span class="w-4 h-4 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-[10px] font-bold">✓</span>
                    @elseif($processing->medical_status === 'unfit')
                        <span class="w-4 h-4 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center text-[10px] font-bold">✕</span>
                    @else
                        <span class="w-2 h-2 rounded-full bg-slate-500"></span>
                    @endif
                </div>
                <p class="text-xs font-bold" :class="activeTab === 'medical' ? 'text-white' : 'text-slate-300'">Medical Screening</p>
                <p class="text-[11px] mt-0.5 capitalize font-medium
                    {{ $processing->medical_status === 'fit' ? 'text-emerald-400' : ($processing->medical_status === 'unfit' ? 'text-rose-400' : 'text-slate-500') }}">
                    {{ $processing->medical_status }}
                </p>
            </button>

            <!-- 2. MOL / Calling -->
            <button type="button" @click="activeTab = 'mol'"
                class="p-3.5 rounded-2xl border text-left transition relative"
                :class="activeTab === 'mol' ? 'bg-amber-950/40 border-amber-500 ring-1 ring-amber-500/50 text-white' : 'bg-slate-900/60 border-slate-800/80 text-slate-400 hover:border-slate-700'">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider font-mono">Stage 2</span>
                    @if($processing->is_mol_approved)
                        <span class="w-4 h-4 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-[10px] font-bold">✓</span>
                    @elseif($processing->mol_status === 'rejected')
                        <span class="w-4 h-4 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center text-[10px] font-bold">✕</span>
                    @else
                        <span class="w-2 h-2 rounded-full bg-slate-500"></span>
                    @endif
                </div>
                <p class="text-xs font-bold" :class="activeTab === 'mol' ? 'text-white' : 'text-slate-300'">MOL / Calling Permit</p>
                <p class="text-[11px] mt-0.5 capitalize font-medium
                    {{ $processing->mol_status === 'approved' ? 'text-emerald-400' : ($processing->mol_status === 'rejected' ? 'text-rose-400' : 'text-slate-500') }}">
                    {{ $processing->mol_status }}
                </p>
            </button>

            <!-- 3. Visa -->
            <button type="button" @click="activeTab = 'visa'"
                class="p-3.5 rounded-2xl border text-left transition relative"
                :class="activeTab === 'visa' ? 'bg-purple-950/40 border-purple-500 ring-1 ring-purple-500/50 text-white' : 'bg-slate-900/60 border-slate-800/80 text-slate-400 hover:border-slate-700'">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider font-mono">Stage 3</span>
                    @if($processing->is_visa_received)
                        <span class="w-4 h-4 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-[10px] font-bold">✓</span>
                    @elseif($processing->visa_status === 'rejected')
                        <span class="w-4 h-4 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center text-[10px] font-bold">✕</span>
                    @else
                        <span class="w-2 h-2 rounded-full bg-slate-500"></span>
                    @endif
                </div>
                <p class="text-xs font-bold" :class="activeTab === 'visa' ? 'text-white' : 'text-slate-300'">Visa Endorsement</p>
                <p class="text-[11px] mt-0.5 capitalize font-medium
                    {{ $processing->visa_status === 'received' ? 'text-emerald-400' : ($processing->visa_status === 'applied' ? 'text-sky-400' : ($processing->visa_status === 'rejected' ? 'text-rose-400' : 'text-slate-500')) }}">
                    {{ $processing->visa_status }}
                </p>
            </button>

            <!-- 4. Labour / FEIMS -->
            <button type="button" @click="activeTab = 'labour'"
                class="p-3.5 rounded-2xl border text-left transition relative"
                :class="activeTab === 'labour' ? 'bg-teal-950/40 border-teal-500 ring-1 ring-teal-500/50 text-white' : 'bg-slate-900/60 border-slate-800/80 text-slate-400 hover:border-slate-700'">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider font-mono">Stage 4</span>
                    @if($processing->is_labour_approved)
                        <span class="w-4 h-4 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-[10px] font-bold">✓</span>
                    @elseif($processing->labour_status === 'rejected')
                        <span class="w-4 h-4 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center text-[10px] font-bold">✕</span>
                    @else
                        <span class="w-2 h-2 rounded-full bg-slate-500"></span>
                    @endif
                </div>
                <p class="text-xs font-bold" :class="activeTab === 'labour' ? 'text-white' : 'text-slate-300'">FEIMS Labour</p>
                <p class="text-[11px] mt-0.5 capitalize font-medium
                    {{ $processing->labour_status === 'approved' ? 'text-emerald-400' : ($processing->labour_status === 'rejected' ? 'text-rose-400' : 'text-slate-500') }}">
                    {{ $processing->labour_status }}
                </p>
            </button>

            <!-- 5. Flight & Deployment -->
            <button type="button" @click="activeTab = 'deployment'"
                class="p-3.5 rounded-2xl border text-left transition relative"
                :class="activeTab === 'deployment' ? 'bg-indigo-950/40 border-indigo-500 ring-1 ring-indigo-500/50 text-white' : 'bg-slate-900/60 border-slate-800/80 text-slate-400 hover:border-slate-700'">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider font-mono">Stage 5</span>
                    @if($processing->is_deployed)
                        <span class="w-4 h-4 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-[10px] font-bold">✓</span>
                    @elseif($processing->deployment_status === 'cancelled')
                        <span class="w-4 h-4 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center text-[10px] font-bold">✕</span>
                    @else
                        <span class="w-2 h-2 rounded-full bg-slate-500"></span>
                    @endif
                </div>
                <p class="text-xs font-bold" :class="activeTab === 'deployment' ? 'text-white' : 'text-slate-300'">Ticketing & Departure</p>
                <p class="text-[11px] mt-0.5 capitalize font-medium
                    {{ $processing->deployment_status === 'departed' ? 'text-emerald-400' : ($processing->deployment_status === 'ticket_issued' ? 'text-indigo-400' : 'text-slate-500') }}">
                    {{ str_replace('_', ' ', $processing->deployment_status) }}
                </p>
            </button>
        </div>

        <!-- Stage Detail Cards (Forms) -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl">
            <!-- STAGE 1: MEDICAL SCREENING -->
            <div x-show="activeTab === 'medical'" x-cloak>
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-800">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center">
                            <span class="w-2.5 h-2.5 rounded-full bg-sky-400 mr-2"></span>
                            Stage 1: Medical Screening & Fitness Assessment
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Record GAMCA / accredited medical clinic screening test results, report serial numbers, and fitness clearance.</p>
                    </div>
                    @if($processing->is_medical_fit)
                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 px-3 py-1 rounded-xl text-xs font-bold flex items-center">
                            ✓ Medical Fit Verified
                        </span>
                    @endif
                </div>

                @if(auth()->user()->hasRole(['documentation', 'head', 'superuser']))
                    <form method="POST" action="{{ route('processing.medical', $candidate) }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Medical Clinic / Center <span class="text-rose-400">*</span></label>
                                <input type="text" name="medical_center" value="{{ old('medical_center', $processing->medical_center ?? '') }}" required placeholder="e.g. GAMCA Health Center, Star Diagnostic"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-sky-500">
                                @error('medical_center') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Examination Date <span class="text-rose-400">*</span></label>
                                <input type="date" name="medical_date" value="{{ old('medical_date', optional($processing->medical_date)->format('Y-m-d')) }}" required
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-sky-500">
                                @error('medical_date') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Report Expiry Date</label>
                                <input type="date" name="medical_expiry_date" value="{{ old('medical_expiry_date', optional($processing->medical_expiry_date)->format('Y-m-d')) }}"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-sky-500">
                                @error('medical_expiry_date') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Medical Report / GCC Slip #</label>
                                <input type="text" name="medical_report_number" value="{{ old('medical_report_number', $processing->medical_report_number ?? '') }}" placeholder="e.g. GCC-2026-98124"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-sky-500">
                                @error('medical_report_number') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Screening Result / Fitness Status <span class="text-rose-400">*</span></label>
                                <select name="medical_status" required class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-sky-500">
                                    <option value="pending" {{ old('medical_status', $processing->medical_status) === 'pending' ? 'selected' : '' }}>Pending Screening / Lab Test In-Progress</option>
                                    <option value="fit" {{ old('medical_status', $processing->medical_status) === 'fit' ? 'selected' : '' }}>Fit (Cleared for Overseas Employment)</option>
                                    <option value="unfit" {{ old('medical_status', $processing->medical_status) === 'unfit' ? 'selected' : '' }}>Unfit (Failed Medical Examination)</option>
                                </select>
                                @error('medical_status') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Medical Screening Notes & Observations</label>
                            <textarea name="medical_notes" rows="2" placeholder="e.g. Chest X-ray normal, blood tests non-reactive, vaccinated."
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-sky-500">{{ old('medical_notes', $processing->medical_notes ?? '') }}</textarea>
                            @error('medical_notes') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="bg-sky-600 hover:bg-sky-500 text-white font-semibold px-4 py-2 rounded-xl text-xs transition shadow-md shadow-sky-600/20">
                                Save Medical Assessment
                            </button>
                        </div>
                    </form>
                @else
                    <div class="p-4 bg-slate-950/60 rounded-xl border border-slate-800 text-xs text-slate-400">
                        <p><strong>Medical Center:</strong> {{ $processing->medical_center ?? 'Not recorded' }}</p>
                        <p class="mt-1"><strong>Status:</strong> <span class="capitalize font-semibold text-slate-200">{{ $processing->medical_status }}</span></p>
                        <p class="mt-1"><strong>Date:</strong> {{ optional($processing->medical_date)->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                @endif
            </div>

            <!-- STAGE 2: MOL / CALLING PERMIT -->
            <div x-show="activeTab === 'mol'" x-cloak>
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-800">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400 mr-2"></span>
                            Stage 2: Ministry of Labour (MOL) / Calling Visa Permit
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Overseas destination government work permit and calling visa approval tracking.</p>
                    </div>
                    @if($processing->is_mol_approved)
                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 px-3 py-1 rounded-xl text-xs font-bold flex items-center">
                            ✓ MOL Permit Approved
                        </span>
                    @endif
                </div>

                @if(auth()->user()->hasRole(['documentation', 'head', 'superuser']))
                    <form method="POST" action="{{ route('processing.mol', $candidate) }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">MOL / Calling Reference #</label>
                                <input type="text" name="mol_reference" value="{{ old('mol_reference', $processing->mol_reference ?? '') }}" placeholder="e.g. MOL-QAT-88129"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-amber-500">
                                @error('mol_reference') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">MOL Submission Date</label>
                                <input type="date" name="mol_submission_date" value="{{ old('mol_submission_date', optional($processing->mol_submission_date)->format('Y-m-d')) }}"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-amber-500">
                                @error('mol_submission_date') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">MOL Approval Date</label>
                                <input type="date" name="mol_approval_date" value="{{ old('mol_approval_date', optional($processing->mol_approval_date)->format('Y-m-d')) }}"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-amber-500">
                                @error('mol_approval_date') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Permit Expiry Date</label>
                                <input type="date" name="mol_expiry_date" value="{{ old('mol_expiry_date', optional($processing->mol_expiry_date)->format('Y-m-d')) }}"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-amber-500">
                                @error('mol_expiry_date') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">MOL Permit Status <span class="text-rose-400">*</span></label>
                                <select name="mol_status" required class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-amber-500">
                                    <option value="pending" {{ old('mol_status', $processing->mol_status) === 'pending' ? 'selected' : '' }}>Pending / Submitted to Ministry</option>
                                    <option value="approved" {{ old('mol_status', $processing->mol_status) === 'approved' ? 'selected' : '' }}>Approved (Calling Visa Issued)</option>
                                    <option value="rejected" {{ old('mol_status', $processing->mol_status) === 'rejected' ? 'selected' : '' }}>Rejected / Withdrawn</option>
                                </select>
                                @error('mol_status') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">MOL Notes & Permit Conditions</label>
                            <textarea name="mol_notes" rows="2" placeholder="e.g. Approved under quota batch #4, calling visa valid for 90 days."
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-amber-500">{{ old('mol_notes', $processing->mol_notes ?? '') }}</textarea>
                            @error('mol_notes') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="bg-amber-600 hover:bg-amber-500 text-white font-semibold px-4 py-2 rounded-xl text-xs transition shadow-md shadow-amber-600/20">
                                Update MOL / Calling Permit
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            <!-- STAGE 3: VISA PROCESSING & ENDORSEMENT -->
            <div x-show="activeTab === 'visa'" x-cloak>
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-800">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center">
                            <span class="w-2.5 h-2.5 rounded-full bg-purple-400 mr-2"></span>
                            Stage 3: Embassy Visa Application & Stamping
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Track embassy submission, visa number issuance, validity dates, and passport stamping.</p>
                    </div>
                    @if($processing->is_visa_received)
                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 px-3 py-1 rounded-xl text-xs font-bold flex items-center">
                            ✓ Visa Endorsed & Received
                        </span>
                    @endif
                </div>

                @if(auth()->user()->hasRole(['documentation', 'head', 'superuser']))
                    <form method="POST" action="{{ route('processing.visa', $candidate) }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Visa Number</label>
                                <input type="text" name="visa_number" value="{{ old('visa_number', $processing->visa_number ?? '') }}" placeholder="e.g. V-992184-SA"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-purple-500">
                                @error('visa_number') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Visa Type</label>
                                <input type="text" name="visa_type" value="{{ old('visa_type', $processing->visa_type ?? 'Employment Visa') }}" placeholder="e.g. Work Visa / Employment"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-purple-500">
                                @error('visa_type') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Visa Status <span class="text-rose-400">*</span></label>
                                <select name="visa_status" required class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-purple-500">
                                    <option value="pending" {{ old('visa_status', $processing->visa_status) === 'pending' ? 'selected' : '' }}>Pending Application</option>
                                    <option value="applied" {{ old('visa_status', $processing->visa_status) === 'applied' ? 'selected' : '' }}>Applied (Submitted to Embassy / VFS)</option>
                                    <option value="received" {{ old('visa_status', $processing->visa_status) === 'received' ? 'selected' : '' }}>Received (Visa Stamped / E-Visa Issued)</option>
                                    <option value="rejected" {{ old('visa_status', $processing->visa_status) === 'rejected' ? 'selected' : '' }}>Rejected / Refused</option>
                                </select>
                                @error('visa_status') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Application Date</label>
                                <input type="date" name="visa_application_date" value="{{ old('visa_application_date', optional($processing->visa_application_date)->format('Y-m-d')) }}"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-purple-500">
                                @error('visa_application_date') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Issue Date</label>
                                <input type="date" name="visa_issue_date" value="{{ old('visa_issue_date', optional($processing->visa_issue_date)->format('Y-m-d')) }}"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-purple-500">
                                @error('visa_issue_date') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Expiry Date</label>
                                <input type="date" name="visa_expiry_date" value="{{ old('visa_expiry_date', optional($processing->visa_expiry_date)->format('Y-m-d')) }}"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-purple-500">
                                @error('visa_expiry_date') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Visa Endorsement Remarks</label>
                            <textarea name="visa_notes" rows="2" placeholder="e.g. 2-year multi-entry work visa approved with sponsored work authorization."
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-purple-500">{{ old('visa_notes', $processing->visa_notes ?? '') }}</textarea>
                            @error('visa_notes') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="bg-purple-600 hover:bg-purple-500 text-white font-semibold px-4 py-2 rounded-xl text-xs transition shadow-md shadow-purple-600/20">
                                Update Visa Status
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            <!-- STAGE 4: FEIMS / LABOUR CLEARANCE -->
            <div x-show="activeTab === 'labour'" x-cloak>
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-800">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center">
                            <span class="w-2.5 h-2.5 rounded-full bg-teal-400 mr-2"></span>
                            Stage 4: Government Labour Office / FEIMS Clearance
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Government Department of Foreign Employment (FEIMS) final labour sticker, insurance policy, and foreign employment welfare fund deposit.</p>
                    </div>
                    @if($processing->is_labour_approved)
                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 px-3 py-1 rounded-xl text-xs font-bold flex items-center">
                            ✓ FEIMS Clearance Approved
                        </span>
                    @endif
                </div>

                @if(auth()->user()->hasRole(['documentation', 'head', 'superuser']))
                    <form method="POST" action="{{ route('processing.labour', $candidate) }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">FEIMS Sticker / Approval #</label>
                                <input type="text" name="feims_sticker_number" value="{{ old('feims_sticker_number', $processing->feims_sticker_number ?? '') }}" placeholder="e.g. FEIMS-2026-STK-0921"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-teal-500">
                                @error('feims_sticker_number') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Insurance Policy #</label>
                                <input type="text" name="insurance_policy_number" value="{{ old('insurance_policy_number', $processing->insurance_policy_number ?? '') }}" placeholder="e.g. INS-POL-882190"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-teal-500">
                                @error('insurance_policy_number') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Insurance Expiry Date</label>
                                <input type="date" name="insurance_expiry_date" value="{{ old('insurance_expiry_date', optional($processing->insurance_expiry_date)->format('Y-m-d')) }}"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-teal-500">
                                @error('insurance_expiry_date') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Welfare Deposit Receipt #</label>
                                <input type="text" name="welfare_deposit_receipt" value="{{ old('welfare_deposit_receipt', $processing->welfare_deposit_receipt ?? '') }}" placeholder="e.g. WLF-RCP-11982"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-teal-500">
                                @error('welfare_deposit_receipt') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Labour Approval Date</label>
                                <input type="date" name="labour_approval_date" value="{{ old('labour_approval_date', optional($processing->labour_approval_date)->format('Y-m-d')) }}"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-teal-500">
                                @error('labour_approval_date') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Labour Clearance Status <span class="text-rose-400">*</span></label>
                                <select name="labour_status" required class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-teal-500">
                                    <option value="pending" {{ old('labour_status', $processing->labour_status) === 'pending' ? 'selected' : '' }}>Pending Submission / Verification</option>
                                    <option value="approved" {{ old('labour_status', $processing->labour_status) === 'approved' ? 'selected' : '' }}>Approved (FEIMS Sticker Issued)</option>
                                    <option value="rejected" {{ old('labour_status', $processing->labour_status) === 'rejected' ? 'selected' : '' }}>Rejected / Query Raised</option>
                                </select>
                                @error('labour_status') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Labour Clearance Notes</label>
                            <textarea name="labour_notes" rows="2" placeholder="e.g. Government final labour approval granted. Ready for flight ticketing."
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-teal-500">{{ old('labour_notes', $processing->labour_notes ?? '') }}</textarea>
                            @error('labour_notes') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="bg-teal-600 hover:bg-teal-500 text-white font-semibold px-4 py-2 rounded-xl text-xs transition shadow-md shadow-teal-600/20">
                                Record FEIMS Labour Approval
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            <!-- STAGE 5: FLIGHT TICKETING & DEPLOYMENT -->
            <div x-show="activeTab === 'deployment'" x-cloak>
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-800">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-400 mr-2"></span>
                            Stage 5: Airline Ticketing & Departure Handover
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Issue e-ticket, record flight itinerary, and confirm candidate airport departure for overseas employment.</p>
                    </div>
                    @if($processing->is_deployed)
                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 px-3 py-1 rounded-xl text-xs font-bold flex items-center">
                            ✓ Successfully Deployed & Departed
                        </span>
                    @endif
                </div>

                @if(auth()->user()->hasRole(['documentation', 'head', 'superuser']))
                    <form method="POST" action="{{ route('processing.deployment', $candidate) }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Airline Carrier Name</label>
                                <input type="text" name="airline_name" value="{{ old('airline_name', $processing->airline_name ?? '') }}" placeholder="e.g. Qatar Airways, FlyDubai, Jazeera"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                                @error('airline_name') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Flight Number</label>
                                <input type="text" name="flight_number" value="{{ old('flight_number', $processing->flight_number ?? '') }}" placeholder="e.g. QR-653"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                                @error('flight_number') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Ticket PNR / Booking Code</label>
                                <input type="text" name="ticket_pnr" value="{{ old('ticket_pnr', $processing->ticket_pnr ?? '') }}" placeholder="e.g. PNR-7H9XK2"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                                @error('ticket_pnr') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Flight Departure Date</label>
                                <input type="date" name="flight_date" value="{{ old('flight_date', optional($processing->flight_date)->format('Y-m-d')) }}"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                @error('flight_date') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Departure Time</label>
                                <input type="time" name="departure_time" value="{{ old('departure_time', $processing->departure_time ?? '') }}"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                @error('departure_time') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Deployment Status <span class="text-rose-400">*</span></label>
                                <select name="deployment_status" required class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                    <option value="pending" {{ old('deployment_status', $processing->deployment_status) === 'pending' ? 'selected' : '' }}>Pending Ticketing</option>
                                    <option value="ticket_issued" {{ old('deployment_status', $processing->deployment_status) === 'ticket_issued' ? 'selected' : '' }}>Ticket Issued / Ready to Fly</option>
                                    <option value="departed" {{ old('deployment_status', $processing->deployment_status) === 'departed' ? 'selected' : '' }}>Departed (Deployed to Employer)</option>
                                    <option value="cancelled" {{ old('deployment_status', $processing->deployment_status) === 'cancelled' ? 'selected' : '' }}>Cancelled / Flight Missed</option>
                                </select>
                                @error('deployment_status') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Departure Airport</label>
                                <input type="text" name="departure_airport" value="{{ old('departure_airport', $processing->departure_airport ?? 'TIA (Tribhuvan International Airport)') }}" placeholder="e.g. KTM"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                                @error('departure_airport') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Transit Airport (Optional)</label>
                                <input type="text" name="transit_airport" value="{{ old('transit_airport', $processing->transit_airport ?? '') }}" placeholder="e.g. DXB, DOH"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                                @error('transit_airport') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Destination Airport</label>
                                <input type="text" name="destination_airport" value="{{ old('destination_airport', $processing->destination_airport ?? '') }}" placeholder="e.g. DOH (Hamad Int'l, Qatar)"
                                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                                @error('destination_airport') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Deployment Flight Notes & Briefing</label>
                            <textarea name="deployment_notes" rows="2" placeholder="e.g. Pre-departure orientation completed. Passport handed over with ticket."
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">{{ old('deployment_notes', $processing->deployment_notes ?? '') }}</textarea>
                            @error('deployment_notes') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-2 rounded-xl text-xs transition shadow-md shadow-indigo-600/20">
                                Confirm Ticketing & Departure
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <!-- Physical Passport Custody Log & Movement Tracker -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 mb-5 border-b border-slate-800">
                <div>
                    <h3 class="text-base font-bold text-white flex items-center">
                        <svg class="w-5 h-5 text-amber-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Physical Passport Custody Log
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Auditable custody ledger tracking the physical passport movements between Reception vault, Documentation desk, Embassy, and Candidate handover.</p>
                </div>

                @if(auth()->user()->hasRole(['documentation', 'head', 'superuser']))
                    <button type="button" @click="passportModal = true"
                        class="bg-amber-600/20 hover:bg-amber-600 text-amber-300 hover:text-white border border-amber-500/30 px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Log Custody Movement
                    </button>
                @endif
            </div>

            <!-- Movements Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300 border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 bg-slate-950/40 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                            <th class="py-3 px-3.5">Timestamp</th>
                            <th class="py-3 px-3.5">From Location</th>
                            <th class="py-3 px-3.5">To Location</th>
                            <th class="py-3 px-3.5">Handled By</th>
                            <th class="py-3 px-3.5">Receiver</th>
                            <th class="py-3 px-3.5">Purpose & Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($candidate->passportMovements as $move)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="py-3 px-3.5 font-mono text-slate-400 whitespace-nowrap">
                                    {{ $move->movement_date->format('M d, Y H:i') }}
                                </td>
                                <td class="py-3 px-3.5 font-medium text-slate-300">
                                    {{ $move->from_location }}
                                </td>
                                <td class="py-3 px-3.5 font-bold text-amber-300">
                                    {{ $move->to_location }}
                                </td>
                                <td class="py-3 px-3.5 text-slate-300">
                                    {{ $move->handler->name ?? 'System' }}
                                </td>
                                <td class="py-3 px-3.5 text-slate-300">
                                    {{ $move->receiver_name ?? '—' }}
                                </td>
                                <td class="py-3 px-3.5">
                                    <p class="font-medium text-white">{{ $move->purpose }}</p>
                                    @if($move->remarks)
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $move->remarks }}</p>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-500">
                                    <p class="text-xs">No physical passport custody movements logged yet.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal: Log Passport Movement -->
        <div x-show="passportModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
            <div @click.away="passportModal = false"
                class="bg-slate-900 border border-slate-800 rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                    <h4 class="text-base font-bold text-white flex items-center">
                        <svg class="w-5 h-5 text-amber-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Log Passport Physical Movement
                    </h4>
                    <button type="button" @click="passportModal = false" class="text-slate-400 hover:text-white">✕</button>
                </div>

                <form method="POST" action="{{ route('processing.passport-movement', $candidate) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">From Location <span class="text-rose-400">*</span></label>
                        <select name="from_location" required class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-amber-500">
                            @foreach(\App\Models\PassportMovement::LOCATIONS as $loc)
                                <option value="{{ $loc }}">{{ $loc }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">To Location (Destination Custody) <span class="text-rose-400">*</span></label>
                        <select name="to_location" required class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-amber-500">
                            @foreach(\App\Models\PassportMovement::LOCATIONS as $loc)
                                <option value="{{ $loc }}" {{ $loop->index === 1 ? 'selected' : '' }}>{{ $loc }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Receiver Name / Courier / Officer</label>
                        <input type="text" name="receiver_name" placeholder="e.g. Ramesh KC (Embassy PRO), Clinic Desk"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Purpose of Movement <span class="text-rose-400">*</span></label>
                        <input type="text" name="purpose" required placeholder="e.g. Sent for visa biometric stamping at Embassy"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Remarks & Envelope / Slip ID</label>
                        <textarea name="remarks" rows="2" placeholder="e.g. Stored in Vault Lock 4B, bag #882."
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-amber-500"></textarea>
                    </div>

                    <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-800">
                        <button type="button" @click="passportModal = false"
                            class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="bg-amber-600 hover:bg-amber-500 text-white font-semibold px-4 py-2 rounded-xl text-xs transition shadow-md shadow-amber-600/20">
                            Confirm Custody Transfer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
