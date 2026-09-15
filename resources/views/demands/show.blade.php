<x-layouts.app title="Demand Dossier — Lot #{{ $demand->lot_number }}">
    <div class="space-y-6 max-w-7xl mx-auto">
        
        <!-- Breadcrumb & Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('demands.index') }}" class="hover:text-slate-200 transition">Demands</a>
                    <span>/</span>
                    <span class="text-slate-200 font-mono">Lot #{{ $demand->lot_number }}</span>
                </div>
                <div class="flex items-center space-x-3">
                    <h1 class="text-2xl font-bold text-white tracking-tight">{{ $demand->title }}</h1>
                    @if($demand->status === 'active')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                            Active Recruitment Lot
                        </span>
                    @elseif($demand->status === 'completed')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">
                            Completed
                        </span>
                    @elseif($demand->status === 'expired')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                            Expired Lot
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-800 text-slate-400 border border-slate-700">
                            Cancelled
                        </span>
                    @endif
                </div>
                <div class="flex items-center space-x-3 text-xs text-slate-400 mt-1">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-mono font-bold bg-amber-500/10 text-amber-300 border border-amber-500/20">
                        Lot #{{ $demand->lot_number }}
                    </span>
                    <span class="font-mono text-indigo-400">{{ $demand->demand_code }}</span>
                    <span>•</span>
                    <a href="{{ route('companies.show', $demand->company) }}" class="text-slate-200 hover:text-indigo-400 font-medium transition">
                        {{ $demand->company?->name }}
                    </a>
                    <span>•</span>
                    <span>{{ $demand->country?->name }} ({{ $demand->country?->iso_code }})</span>
                </div>
            </div>
            
            <div class="flex flex-wrap items-center gap-2">
                @if(auth()->user()->hasRole(['superuser', 'head', 'pro']))
                <a href="{{ route('candidates.create', ['demand_id' => $demand->id]) }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white shadow-lg shadow-emerald-600/25 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    + Register Candidate
                </a>
                <a href="{{ route('demands.edit', $demand) }}"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition">
                    Edit Demand
                </a>
                <form method="POST" action="{{ route('demands.toggle-status', $demand) }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800/60 hover:bg-slate-700 {{ $demand->status === 'active' ? 'text-amber-400' : 'text-emerald-400' }} transition">
                        {{ $demand->status === 'active' ? 'Mark Completed' : 'Reactivate Lot' }}
                    </button>
                </form>
                @endif
                <a href="{{ route('demands.index') }}"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition">
                    Back
                </a>
            </div>
        </div>

        @php
            $lotEnrolled = $demand->candidates_count ?? $demand->candidates->count();
            $lotQuota = (int) $demand->total_quota;
            $lotRemaining = max(0, $lotQuota - $lotEnrolled);
            $lotPct = $lotQuota > 0 ? min(100, round(($lotEnrolled / $lotQuota) * 100)) : 0;
        @endphp

        <!-- Metric Badges -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Approved Quota</p>
                <p class="text-2xl font-bold text-indigo-400 mt-1 font-mono">{{ $lotQuota }} <span class="text-xs text-slate-400 font-sans">workers</span></p>
            </div>
            <div class="bg-slate-900/60 border border-emerald-500/20 rounded-2xl p-4 shadow-sm bg-gradient-to-br from-slate-900/60 to-emerald-950/20">
                <p class="text-[10px] font-semibold text-emerald-400/90 uppercase tracking-wider">Enrolled Candidates</p>
                <p class="text-2xl font-bold text-white mt-1 font-mono">{{ $lotEnrolled }}</p>
                <p class="text-[10px] text-emerald-400/80 mt-0.5 font-medium">{{ $lotPct }}% Quota Filled</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Quota Remaining</p>
                <p class="text-2xl font-bold text-amber-400 mt-1 font-mono">{{ $lotRemaining }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Vacancies Open</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Active Trades</p>
                <p class="text-2xl font-bold text-white mt-1 font-mono">{{ $demand->demandJobs->count() }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Positions</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Wage Range</p>
                <p class="text-base font-bold text-emerald-400 mt-1 font-mono truncate">
                    {{ number_format($demand->demandJobs->min('basic_salary'), 0) }} - {{ number_format($demand->demandJobs->max('basic_salary'), 0) }}
                </p>
                <p class="text-[10px] text-slate-500 mt-0.5">{{ $demand->currency }} / month</p>
            </div>
        </div>

        <!-- Lot & Employer Information Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl">
                <h2 class="text-sm font-semibold text-white border-b border-slate-800/80 pb-2 mb-4">Overseas Employer Dossier</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <dt class="text-slate-400 font-medium">Overseas Employer</dt>
                        <dd class="text-white font-semibold mt-1">
                            <a href="{{ route('companies.show', $demand->company) }}" class="hover:text-indigo-400 underline">
                                {{ $demand->company?->name }}
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-medium">Destination Country</dt>
                        <dd class="text-white mt-1 flex items-center space-x-1.5">
                            <span class="font-mono text-indigo-400 font-bold bg-slate-800 px-1.5 py-0.5 rounded">{{ $demand->country?->iso_code }}</span>
                            <span>{{ $demand->country?->name }}</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-medium">HR / Key Contact</dt>
                        <dd class="text-slate-200 mt-1">{{ $demand->company?->contact_person ?? '—' }} ({{ $demand->company?->contact_phone ?? '—' }})</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-medium">Commercial License No.</dt>
                        <dd class="text-slate-200 font-mono mt-1">{{ $demand->company?->registration_number ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-medium">Government Approval Date</dt>
                        <dd class="text-slate-200 font-mono mt-1">{{ $demand->approval_date ? $demand->approval_date->format('F d, Y') : '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-medium">Lot Expiry Date</dt>
                        <dd class="font-mono mt-1 {{ $demand->isExpired() ? 'text-rose-400 font-semibold' : 'text-slate-200' }}">
                            {{ $demand->expiry_date ? $demand->expiry_date->format('F d, Y') : 'Open validity' }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl">
                <h2 class="text-sm font-semibold text-white border-b border-slate-800/80 pb-2 mb-4">Terms & Overtime Notes</h2>
                <div class="space-y-3 text-xs">
                    <p class="text-slate-300 whitespace-pre-wrap leading-relaxed">
                        {{ $demand->notes ?? 'Standard foreign employment conditions apply. Refer to the trade breakdown below for specific amenities.' }}
                    </p>
                    <div class="border-t border-slate-800/80 pt-3 space-y-1 text-slate-400 text-[11px]">
                        <p class="flex justify-between">
                            <span>Created At:</span>
                            <span class="text-slate-200 font-mono">{{ $demand->created_at->format('M d, Y H:i') }}</span>
                        </p>
                        <p class="flex justify-between">
                            <span>Issued By:</span>
                            <span class="text-slate-200">{{ $demand->creator?->name ?? 'System' }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trade Breakdown Table -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-white tracking-tight">Approved Trade Vacancies & Wage Structure</h2>
                    <p class="text-xs text-slate-400">Position requirements, gender allocations, and salary benefits under Lot #{{ $demand->lot_number }}.</p>
                </div>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-950/60 border-b border-slate-800/80 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3.5">Trade Category</th>
                                <th class="px-6 py-3.5">Specific Designation</th>
                                <th class="px-6 py-3.5">Gender</th>
                                <th class="px-6 py-3.5">Quota & Enrollment</th>
                                <th class="px-6 py-3.5">Basic Salary</th>
                                <th class="px-6 py-3.5">Contract</th>
                                <th class="px-6 py-3.5">Amenities Included</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60 text-slate-300">
                            @foreach($demand->demandJobs as $job)
                                <tr class="hover:bg-slate-800/30 transition">
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-800 text-indigo-300 border border-slate-700">
                                            {{ $job->jobCategory?->name ?? 'General' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-white">
                                        {{ $job->job_title }}
                                    </td>
                                    <td class="px-6 py-4 capitalize font-mono text-slate-300">
                                        {{ $job->gender }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $jobEnrolled = $job->candidates_count ?? 0;
                                            $jobQuota = (int) $job->quota;
                                            $jobPct = $jobQuota > 0 ? min(100, round(($jobEnrolled / $jobQuota) * 100)) : 0;
                                        @endphp
                                        <div class="space-y-1.5 min-w-[110px]">
                                            <div class="flex items-center justify-between text-xs font-mono">
                                                <span class="font-bold text-white">{{ $jobEnrolled }} <span class="text-slate-400 font-normal">/ {{ $jobQuota }}</span></span>
                                                <span class="text-[10px] font-bold {{ $jobPct >= 100 ? 'text-amber-400' : 'text-emerald-400' }}">{{ $jobPct }}%</span>
                                            </div>
                                            <div class="w-full bg-slate-950 rounded-full h-1.5 border border-slate-800 overflow-hidden">
                                                <div class="h-1.5 rounded-full {{ $jobPct >= 100 ? 'bg-amber-400' : 'bg-emerald-500' }}" style="width: {{ $jobPct }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-mono font-bold text-emerald-400">
                                        {{ number_format($job->basic_salary, 2) }} {{ $demand->currency }}
                                    </td>
                                    <td class="px-6 py-4 font-mono text-slate-300">
                                        {{ $job->contract_years }} {{ Str::plural('year', $job->contract_years) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1">
                                            @if($job->food_provided)
                                                <span class="px-1.5 py-0.5 rounded text-[10px] bg-emerald-500/10 text-emerald-300 border border-emerald-500/20">Food</span>
                                            @endif
                                            @if($job->accommodation_provided)
                                                <span class="px-1.5 py-0.5 rounded text-[10px] bg-blue-500/10 text-blue-300 border border-blue-500/20">Accomm.</span>
                                            @endif
                                            @if($job->transport_provided)
                                                <span class="px-1.5 py-0.5 rounded text-[10px] bg-purple-500/10 text-purple-300 border border-purple-500/20">Transport</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($job->status === 'active')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                                Open
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-800 text-slate-400 border border-slate-700">
                                                Closed
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('candidates.create', ['demand_id' => $demand->id, 'demand_job_id' => $job->id]) }}"
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-300 border border-emerald-500/30 text-xs font-semibold transition"
                                            title="Enroll candidate for this specific trade">
                                            + Enroll
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Candidates Enrolled Under This Demand Lot -->
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <div class="flex items-center space-x-2">
                        <h2 class="text-base font-bold text-white tracking-tight">Enrolled Candidates in Lot #{{ $demand->lot_number }}</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 font-mono">
                            {{ $demand->candidates->count() }} Enrolled
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">All candidates registered, processing, or deployed specifically for this lot.</p>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('candidates.create', ['demand_id' => $demand->id]) }}"
                        class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white shadow-lg shadow-emerald-600/20 transition">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        + Register Candidate
                    </a>
                </div>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-950/60 border-b border-slate-800/80 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3.5">Candidate</th>
                                <th class="px-6 py-3.5">Passport No.</th>
                                <th class="px-6 py-3.5">Trade Position</th>
                                <th class="px-6 py-3.5">Lifecycle Stage</th>
                                <th class="px-6 py-3.5">Medical</th>
                                <th class="px-6 py-3.5">Assigned PRO</th>
                                <th class="px-6 py-3.5">Enrolled Date</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60 text-slate-300">
                            @forelse($demand->candidates as $candidate)
                                <tr class="hover:bg-slate-800/30 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center text-white font-bold text-xs shrink-0 shadow-sm">
                                                {{ strtoupper(substr($candidate->first_name, 0, 1)) }}{{ strtoupper(substr($candidate->last_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <a href="{{ route('candidates.show', $candidate) }}" class="font-semibold text-white hover:text-indigo-400 transition">
                                                    {{ $candidate->full_name }}
                                                </a>
                                                <p class="text-[11px] font-mono text-slate-400">{{ $candidate->candidate_code }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-mono font-bold text-slate-200 uppercase bg-slate-950 px-2 py-0.5 rounded border border-slate-800">
                                            {{ $candidate->passport_number }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-white">
                                        {{ $candidate->demandJob?->job_title ?? 'General' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($candidate->status === 'registered')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-800 text-slate-300 border border-slate-700">Registered</span>
                                        @elseif(in_array($candidate->status, ['shortlisted', 'interview', 'selected']))
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-indigo-500/10 text-indigo-300 border border-indigo-500/20">
                                                {{ \App\Models\Candidate::STATUSES[$candidate->status] ?? $candidate->status }}
                                            </span>
                                        @elseif(in_array($candidate->status, ['visa_applied', 'visa_received']))
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-amber-500/10 text-amber-300 border border-amber-500/20">
                                                {{ \App\Models\Candidate::STATUSES[$candidate->status] ?? $candidate->status }}
                                            </span>
                                        @elseif($candidate->status === 'deployed')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Deployed</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                                {{ \App\Models\Candidate::STATUSES[$candidate->status] ?? $candidate->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($candidate->medical_status === 'fit')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Fit</span>
                                        @elseif($candidate->medical_status === 'unfit')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20">Unfit</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-amber-500/10 text-amber-400 border border-amber-500/20">Pending</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-slate-400">
                                        {{ $candidate->pro?->name ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-400 font-mono text-[11px]">
                                        {{ $candidate->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('candidates.show', $candidate) }}"
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs transition">
                                            View Dossier
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-8 text-center text-slate-500">
                                        No candidates enrolled in this recruitment lot yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>
