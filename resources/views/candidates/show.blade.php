<x-layouts.app title="Candidate Dossier — {{ $candidate->full_name }} ({{ $candidate->candidate_code }})">
    <div class="space-y-6 max-w-7xl mx-auto"
        x-data="{
            demands: {{ Js::from($demands) }},
            assignDemandId: '{{ $candidate->demand_id ?? '' }}',
            assignJobId: '{{ $candidate->demand_job_id ?? '' }}',

            get assignJobs() {
                if (!this.assignDemandId) return [];
                const d = this.demands.find(item => item.id == this.assignDemandId);
                return d ? (d.demand_jobs || []) : [];
            }
        }">

        <!-- Top Navigation & Action Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('candidates.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-400 hover:text-white transition mb-1">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Candidate Directory
                </a>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-bold text-white tracking-tight">{{ $candidate->full_name }}</h1>
                    <span class="px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-indigo-950/80 text-indigo-300 border border-indigo-700/50">
                        {{ $candidate->candidate_code }}
                    </span>
                    @php
                        $statusStyles = [
                            'registered' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                            'shortlisted' => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
                            'interview' => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20',
                            'selected' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                            'visa_applied' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
                            'visa_received' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                            'deployed' => 'bg-teal-500/10 text-teal-300 border-teal-500/30',
                            'rejected' => 'bg-rose-500/10 text-rose-400 border-rose-500/20',
                            'cancelled' => 'bg-slate-800 text-slate-400 border-slate-700',
                        ];
                        $style = $statusStyles[$candidate->status] ?? 'bg-slate-800 text-slate-400 border-slate-700';
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $style }}">
                        ● {{ \App\Models\Candidate::STATUSES[$candidate->status] ?? ucfirst($candidate->status) }}
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-1">
                    Registered on {{ $candidate->created_at->format('M d, Y') }} ({{ $candidate->created_at->diffForHumans() }})
                    @if($candidate->creator)
                        by <span class="text-slate-300">{{ $candidate->creator->name }}</span>
                    @endif
                </p>
            </div>

            <div class="flex items-center space-x-2">
                <button type="button" onclick="window.print()"
                    class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700/60 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Print Dossier
                </button>

                <a href="{{ route('candidates.documents.index', $candidate) }}"
                    class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-600/20 text-emerald-300 hover:bg-emerald-600/30 border border-emerald-500/30 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Document Vault
                </a>

                <a href="{{ route('candidates.ledger.show', $candidate) }}"
                    class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold bg-amber-600/20 text-amber-300 hover:bg-amber-600/30 border border-amber-500/30 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Accounts Ledger
                </a>

                <a href="{{ route('processing.show', $candidate) }}"
                    class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold bg-indigo-600/20 text-indigo-300 hover:bg-indigo-600/30 border border-indigo-500/30 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Processing Pipeline
                </a>

                @if(auth()->user()->hasRole(['superuser', 'head', 'pro', 'reception', 'documentation']))
                <a href="{{ route('candidates.edit', $candidate) }}"
                    class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Profile
                </a>
                @endif

                @if(auth()->user()->hasRole(['superuser', 'head']))
                <form method="POST" action="{{ route('candidates.destroy', $candidate) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this candidate record?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="p-2 text-slate-400 hover:text-rose-400 hover:bg-rose-950/40 rounded-xl transition" title="Delete Candidate">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
                @endif
            </div>
        </div>

        <!-- Recruitment Stepper Timeline -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-xl">
            <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Overseas Recruitment Pipeline</h2>
            @php
                $stages = [
                    'registered' => 'Registered',
                    'shortlisted' => 'Shortlisted',
                    'interview' => 'Interview',
                    'selected' => 'Selected',
                    'visa_applied' => 'Visa Applied',
                    'visa_received' => 'Visa Issued',
                    'deployed' => 'Deployed',
                ];
                $stageKeys = array_keys($stages);
                $currentIdx = array_search($candidate->status, $stageKeys);
                $isSpecialStatus = in_array($candidate->status, ['rejected', 'cancelled']);
            @endphp

            @if($isSpecialStatus)
                <div class="p-3 bg-rose-950/40 border border-rose-800/60 rounded-xl text-rose-300 text-xs flex items-center space-x-2">
                    <svg class="w-5 h-5 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>This candidate file is currently marked as <strong>{{ ucfirst($candidate->status) }}</strong>.</span>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-7 gap-2">
                    @foreach($stages as $key => $label)
                        @php
                            $stepIdx = array_search($key, $stageKeys);
                            $isPassed = $currentIdx !== false && $stepIdx < $currentIdx;
                            $isCurrent = $currentIdx !== false && $stepIdx === $currentIdx;
                        @endphp
                        <div class="relative flex flex-col items-center text-center p-2.5 rounded-xl border transition
                            {{ $isCurrent ? 'bg-indigo-600/20 border-indigo-500/50 text-white shadow-lg shadow-indigo-600/20' : ($isPassed ? 'bg-emerald-950/20 border-emerald-500/30 text-emerald-300' : 'bg-slate-950/40 border-slate-800/60 text-slate-500') }}">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold mb-1.5
                                {{ $isCurrent ? 'bg-indigo-600 text-white' : ($isPassed ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-400') }}">
                                @if($isPassed)
                                    ✓
                                @else
                                    {{ $loop->iteration }}
                                @endif
                            </div>
                            <span class="text-[11px] font-semibold leading-tight">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left 2 Columns: Candidate Information Dossier -->
            <div class="lg:col-span-2 space-y-6">

                <!-- 1. Passport Credentials Card -->
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-800/80 pb-3">
                        <h2 class="text-sm font-bold text-white flex items-center">
                            <svg class="w-4 h-4 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                            </svg>
                            Passport & Travel Credentials
                        </h2>
                        @php $validity = $candidate->passport_validity_status; @endphp
                        @if($validity === 'valid')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                ● Valid Travel Document
                            </span>
                        @elseif($validity === 'expiring_soon')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                ⚠️ Expiring Soon (<6 Months)
                            </span>
                        @elseif($validity === 'expired')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                ✕ Expired Document
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-3 bg-slate-950/60 rounded-xl border border-slate-800">
                            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Passport Number</span>
                            <div class="font-mono text-xl font-bold text-white mt-0.5 tracking-wider">
                                {{ $candidate->passport_number }}
                            </div>
                        </div>

                        <div class="p-3 bg-slate-950/60 rounded-xl border border-slate-800">
                            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Place of Issue</span>
                            <div class="text-sm font-semibold text-white mt-0.5">
                                {{ $candidate->passport_issue_place ?? 'Not Recorded' }}
                            </div>
                        </div>

                        <div class="p-3 bg-slate-950/60 rounded-xl border border-slate-800">
                            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Issue Date</span>
                            <div class="text-sm font-semibold text-white mt-0.5">
                                {{ $candidate->passport_issue_date ? $candidate->passport_issue_date->format('d M, Y') : 'N/A' }}
                            </div>
                        </div>

                        <div class="p-3 bg-slate-950/60 rounded-xl border border-slate-800">
                            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Expiry Date</span>
                            <div class="text-sm font-semibold text-white mt-0.5">
                                {{ $candidate->passport_expiry_date ? $candidate->passport_expiry_date->format('d M, Y') : 'N/A' }}
                                @if($candidate->passport_expiry_date)
                                    <span class="text-[10px] text-slate-400 ml-1">({{ $candidate->passport_expiry_date->diffForHumans() }})</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Personal Bio & Contacts -->
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
                    <div class="border-b border-slate-800/80 pb-3">
                        <h2 class="text-sm font-bold text-white flex items-center">
                            <svg class="w-4 h-4 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Personal Bio & Contacts
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="text-slate-400 block text-[11px]">Gender</span>
                            <span class="text-white font-semibold capitalize">{{ $candidate->gender }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Date of Birth</span>
                            <span class="text-white font-semibold">
                                {{ $candidate->date_of_birth ? $candidate->date_of_birth->format('d M, Y') : 'N/A' }}
                                @if($candidate->age)
                                    <span class="text-slate-400 font-normal">({{ $candidate->age }} years old)</span>
                                @endif
                            </span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Primary Phone</span>
                            <span class="text-white font-mono font-semibold">{{ $candidate->phone ?? 'Not provided' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Alternate Phone</span>
                            <span class="text-slate-300 font-mono">{{ $candidate->alt_phone ?? 'None' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Email Address</span>
                            <span class="text-slate-300">{{ $candidate->email ?? 'Not provided' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">District / Province</span>
                            <span class="text-white font-semibold">{{ $candidate->district ?? 'N/A' }}{{ $candidate->province ? ', ' . $candidate->province : '' }}</span>
                        </div>
                    </div>

                    @if($candidate->address)
                    <div class="pt-2 border-t border-slate-800/60 text-xs">
                        <span class="text-slate-400 block text-[11px]">Full Residential Address:</span>
                        <p class="text-slate-300 mt-0.5">{{ $candidate->address }}</p>
                    </div>
                    @endif
                </div>

                <!-- 3. Work Experience & Medical Screening -->
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
                    <div class="border-b border-slate-800/80 pb-3">
                        <h2 class="text-sm font-bold text-white flex items-center">
                            <svg class="w-4 h-4 mr-2 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Work Experience & Medical Screening
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-3.5 bg-slate-950/60 rounded-xl border border-slate-800">
                            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Experience Profile</span>
                            <div class="mt-1 flex items-center space-x-2">
                                @if($candidate->experience_type === 'returnee')
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold bg-indigo-500/10 text-indigo-300 border border-indigo-500/20">
                                        Returnee / Overseas Experience
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold bg-slate-800 text-slate-300">
                                        Fresher (First Deployment)
                                    </span>
                                @endif
                            </div>
                            @if($candidate->experience_details)
                                <p class="text-xs text-slate-300 mt-2 leading-relaxed">
                                    {{ $candidate->experience_details }}
                                </p>
                            @endif
                        </div>

                        <div class="p-3.5 bg-slate-950/60 rounded-xl border border-slate-800">
                            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Medical Status</span>
                            <div class="mt-1">
                                @if($candidate->medical_status === 'fit')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        ● Medically Fit
                                    </span>
                                @elseif($candidate->medical_status === 'unfit')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                        ● Medically Unfit
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-800 text-slate-400">
                                        ○ Pending Medical Examination
                                    </span>
                                @endif
                            </div>
                            <p class="text-[11px] text-slate-400 mt-2">
                                GCC / GAMCA medical verification required for visa endorsement and labour clearance.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 4. Notes & Operational Log -->
                @if($candidate->notes)
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-2">
                    <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Internal Notes & History</h2>
                    <div class="p-3.5 bg-slate-950/70 rounded-xl border border-slate-800 text-xs text-slate-300 whitespace-pre-line font-mono leading-relaxed">
                        {{ $candidate->notes }}
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column (1/3 width): Recruitment Assignment & Quick Actions -->
            <div class="space-y-6">

                <!-- Document Compliance Status Card -->
                @php $compliance = $candidate->getComplianceSummary(); @endphp
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-xl space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-800/80 pb-2.5">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Document Checklist</h2>
                        <span class="text-xs font-mono font-bold {{ $compliance['is_compliant'] ? 'text-emerald-400' : 'text-amber-400' }}">
                            {{ $compliance['percentage'] }}%
                        </span>
                    </div>

                    <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500 {{ $compliance['is_compliant'] ? 'bg-emerald-500' : ($compliance['percentage'] >= 50 ? 'bg-amber-500' : 'bg-rose-500') }}"
                            style="width: {{ $compliance['percentage'] }}%"></div>
                    </div>

                    <div class="flex items-center justify-between text-xs text-slate-300">
                        <span>Verified Documents:</span>
                        <span class="font-bold text-white">{{ $compliance['verified_required'] }} / {{ $compliance['total_required'] }} Required</span>
                    </div>

                    <a href="{{ route('candidates.documents.index', $candidate) }}"
                        class="w-full flex items-center justify-center py-2 px-3 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition">
                        Open Document Vault ↗
                    </a>
                </div>

                <!-- Financial Ledger Summary Widget -->
                @php $financialSummary = $candidate->getFinancialSummary(); @endphp
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-xl space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-800/80 pb-3">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Financial Statement</h2>
                        <span class="text-[11px] font-mono font-bold {{ $financialSummary['is_fully_paid'] ? 'text-emerald-400' : 'text-amber-400' }}">
                            {{ $financialSummary['payment_progress'] }}% Paid
                        </span>
                    </div>

                    <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500 {{ $financialSummary['is_fully_paid'] ? 'bg-emerald-500' : 'bg-amber-500' }}"
                            style="width: {{ $financialSummary['payment_progress'] }}%"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div class="bg-slate-950/60 p-2 rounded-xl border border-slate-800">
                            <span class="text-[10px] text-slate-400 block uppercase">Net Fee</span>
                            <span class="font-mono font-bold text-white">NPR {{ number_format($financialSummary['net_payable'], 0) }}</span>
                        </div>
                        <div class="bg-slate-950/60 p-2 rounded-xl border border-slate-800">
                            <span class="text-[10px] text-slate-400 block uppercase">Balance Due</span>
                            <span class="font-mono font-bold text-amber-400">NPR {{ number_format($financialSummary['balance_due'], 0) }}</span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2">
                        <a href="{{ route('candidates.ledger.show', $candidate) }}"
                            class="w-full flex items-center justify-center py-2 px-3 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-md shadow-indigo-600/20 transition">
                            Open Ledger ↗
                        </a>
                        <a href="{{ route('accounts.payments.create', ['candidate_id' => $candidate->id]) }}"
                            class="w-full flex items-center justify-center py-2 px-3 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white shadow-md shadow-emerald-600/20 transition">
                            + Receipt
                        </a>
                    </div>
                </div>

                <!-- Processing Pipeline Status Card -->
                @php
                    $processing = $candidate->processing;
                @endphp
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-xl space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-800/80 pb-3">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Processing Pipeline</h2>
                        @if($processing)
                            <span class="text-[11px] font-mono font-bold text-indigo-400">{{ $processing->overall_progress_percent }}%</span>
                        @endif
                    </div>

                    @if($processing)
                        <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500 {{ $processing->overall_progress_percent >= 100 ? 'bg-emerald-500' : 'bg-indigo-500' }}"
                                style="width: {{ $processing->overall_progress_percent }}%"></div>
                        </div>

                        <div class="flex items-center justify-between text-xs text-slate-300">
                            <span>Active Milestone:</span>
                            <span class="font-bold text-white capitalize">{{ \App\Models\CandidateProcessing::STAGES[$processing->current_stage] ?? $processing->current_stage }}</span>
                        </div>
                    @else
                        <p class="text-xs text-slate-400">Initialize pipeline stages to track medical, visa, and FEIMS clearance.</p>
                    @endif

                    <a href="{{ route('processing.show', $candidate) }}"
                        class="w-full flex items-center justify-center py-2 px-3 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-md shadow-indigo-600/20 transition">
                        Open Processing Dossier ↗
                    </a>
                </div>

                <!-- Assignment Card -->
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-xl space-y-4">
                    <div class="border-b border-slate-800/80 pb-3">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Demand Lot Allocation</h2>
                    </div>

                    @if($candidate->demand)
                        <div class="space-y-3 text-xs">
                            <div class="p-3 bg-indigo-950/30 border border-indigo-800/40 rounded-xl space-y-1">
                                <span class="text-[10px] text-indigo-400 font-bold uppercase tracking-wider">Approved Lot</span>
                                <div class="font-bold text-white text-sm">
                                    <a href="{{ route('demands.show', $candidate->demand) }}" class="hover:underline">
                                        Lot #{{ $candidate->demand->lot_number }}
                                    </a>
                                </div>
                                <p class="text-[11px] text-slate-300 font-medium">{{ $candidate->demand->company?->name }}</p>
                                <p class="text-[10px] text-slate-400">Destination: {{ $candidate->demand->country?->name ?? 'Overseas' }}</p>
                            </div>

                            @if($candidate->demandJob)
                            <div class="p-3 bg-slate-950/60 border border-slate-800 rounded-xl space-y-1">
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Assigned Position</span>
                                <div class="font-bold text-white text-sm">
                                    {{ $candidate->demandJob->job_title }}
                                </div>
                                <div class="flex items-center justify-between text-slate-300 text-[11px] pt-1">
                                    <span>Basic Salary:</span>
                                    <span class="font-mono font-bold text-emerald-400">{{ $candidate->demandJob->currency }} {{ number_format($candidate->demandJob->basic_salary, 2) }}</span>
                                </div>
                                <div class="flex items-center justify-between text-slate-400 text-[10px]">
                                    <span>Contract:</span>
                                    <span>{{ $candidate->demandJob->contract_years }} Years ({{ $candidate->demandJob->working_hours_per_day }}h/day)</span>
                                </div>
                            </div>
                            @endif
                        </div>
                    @else
                        <div class="p-4 bg-slate-950/50 border border-dashed border-slate-800 rounded-xl text-center">
                            <p class="text-xs text-slate-400">Currently in General Pool</p>
                            <p class="text-[10px] text-slate-500 mt-0.5">Not yet assigned to an overseas demand lot.</p>
                        </div>
                    @endif

                    <!-- Assigned PRO -->
                    <div class="pt-2 border-t border-slate-800/60 text-xs">
                        <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider mb-1">Handling PRO Officer</span>
                        @if($candidate->pro)
                            <div class="flex items-center space-x-2.5 p-2 bg-slate-950/40 rounded-xl border border-slate-800">
                                <div class="w-7 h-7 rounded-lg bg-indigo-900/60 text-indigo-300 font-bold flex items-center justify-center text-xs">
                                    {{ substr($candidate->pro->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-white text-xs">{{ $candidate->pro->name }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $candidate->pro->email }}</p>
                                </div>
                            </div>
                        @else
                            <p class="text-slate-500 text-[11px]">No PRO officer assigned.</p>
                        @endif
                    </div>

                    <!-- Quick Reassign Form (Reception, PRO, Documentation, Head, Superuser) -->
                    @if(auth()->user()->hasRole(['superuser', 'head', 'pro', 'reception', 'documentation']))
                    <div class="pt-2 border-t border-slate-800/60">
                        <details class="group">
                            <summary class="cursor-pointer text-xs font-semibold text-indigo-400 hover:text-indigo-300 flex items-center justify-between">
                                <span>Change / Assign Demand</span>
                                <span class="transition group-open:rotate-180">▾</span>
                            </summary>
                            <form method="POST" action="{{ route('candidates.assign-demand', $candidate) }}" class="mt-3 space-y-3">
                                @csrf
                                <div>
                                    <label class="block text-[11px] text-slate-400 mb-1">Demand Lot</label>
                                    <select name="demand_id" x-model="assignDemandId"
                                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                                        <option value="">-- Clear / Pool --</option>
                                        @foreach($demands as $demand)
                                            <option value="{{ $demand->id }}" {{ $candidate->demand_id == $demand->id ? 'selected' : '' }}>
                                                Lot #{{ $demand->lot_number }} — {{ Str::limit($demand->title, 20) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] text-slate-400 mb-1">Trade Position</label>
                                    <select name="demand_job_id" x-model="assignJobId" :disabled="!assignDemandId"
                                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-indigo-500 disabled:opacity-50">
                                        <option value="">-- General Allocation --</option>
                                        <template x-for="job in assignJobs" :key="job.id">
                                            <option :value="job.id" :selected="job.id == '{{ $candidate->demand_job_id }}'" x-text="`${job.job_title} (${job.currency} ${job.basic_salary})`"></option>
                                        </template>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] text-slate-400 mb-1">PRO Officer</label>
                                    <select name="pro_id"
                                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                                        <option value="">-- None --</option>
                                        @foreach($pros as $pro)
                                            <option value="{{ $pro->id }}" {{ $candidate->pro_id == $pro->id ? 'selected' : '' }}>
                                                {{ $pro->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit"
                                    class="w-full bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl py-2 text-xs font-semibold transition">
                                    Update Assignment
                                </button>
                            </form>
                        </details>
                    </div>
                    @endif
                </div>

                <!-- Quick Lifecycle Status Update Form -->
                @if(auth()->user()->hasRole(['superuser', 'head', 'pro', 'reception', 'documentation']))
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-xl space-y-3">
                    <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Update Lifecycle Stage</h2>
                    <form method="POST" action="{{ route('candidates.update-status', $candidate) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">New Workflow Stage</label>
                            <select name="status" required
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                                @foreach(\App\Models\Candidate::STATUSES as $val => $label)
                                    <option value="{{ $val }}" {{ $candidate->status === $val ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Stage Note / Reason</label>
                            <textarea name="notes" rows="2" placeholder="e.g. Passed trade test, visa stamped by embassy..."
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500"></textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-slate-800 hover:bg-slate-700 text-white rounded-xl py-2 text-xs font-semibold transition">
                            Save Stage Transition
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
