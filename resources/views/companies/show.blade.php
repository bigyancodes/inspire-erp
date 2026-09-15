<x-layouts.app title="Employer Profile — {{ $company->name }}">
    <div class="space-y-6 max-w-7xl mx-auto">
        
        <!-- Breadcrumbs & Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('companies.index') }}" class="hover:text-slate-200 transition">Companies</a>
                    <span>/</span>
                    <span class="text-slate-200 font-mono">{{ $company->code }}</span>
                </div>
                <div class="flex items-center space-x-3">
                    <h1 class="text-2xl font-bold text-white tracking-tight">{{ $company->name }}</h1>
                    @if($company->status === 'active')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                            Active Employer
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-800 text-slate-400 border border-slate-700">
                            Inactive / Suspended
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-400 mt-1 flex items-center space-x-2">
                    <span class="font-mono text-indigo-400 font-bold">{{ $company->code }}</span>
                    <span>•</span>
                    <span>{{ $company->city ?? 'Unknown City' }}, {{ $company->country?->name }} ({{ $company->country?->iso_code }})</span>
                    @if($company->registration_number)
                        <span>•</span>
                        <span class="font-mono text-slate-400">CR: {{ $company->registration_number }}</span>
                    @endif
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if(auth()->user()->hasRole(['superuser', 'head', 'pro']))
                <a href="{{ route('candidates.create', ['company_id' => $company->id]) }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white shadow-lg shadow-emerald-600/25 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    + Register Candidate
                </a>
                <a href="{{ route('demands.create', ['company_id' => $company->id]) }}"
                    class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    New Demand Lot
                </a>
                <a href="{{ route('companies.edit', $company) }}"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition">
                    Edit Profile
                </a>
                <form method="POST" action="{{ route('companies.toggle-status', $company) }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800/60 hover:bg-slate-700 {{ $company->status === 'active' ? 'text-amber-400' : 'text-emerald-400' }} transition">
                        {{ $company->status === 'active' ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>
                @endif
            </div>
        </div>

        <!-- Metric Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Approved Quota</p>
                <p class="text-2xl font-bold text-indigo-400 mt-1 font-mono">{{ $totalQuota }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">{{ $company->demands->count() }} Total Demands</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Active Lots</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1 font-mono">{{ $activeLotsCount }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Government Approved</p>
            </div>
            <div class="bg-slate-900/60 border border-emerald-500/20 rounded-2xl p-4 shadow-sm bg-gradient-to-br from-slate-900/60 to-emerald-950/20">
                <p class="text-[10px] font-semibold text-emerald-400/90 uppercase tracking-wider">Enrolled Candidates</p>
                <p class="text-2xl font-bold text-white mt-1 font-mono">{{ $totalCandidates }}</p>
                <p class="text-[10px] text-emerald-400/80 mt-0.5 font-medium">
                    {{ $totalQuota > 0 ? round(($totalCandidates / $totalQuota) * 100) : 0 }}% Quota Filled
                </p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">In Process / Visa</p>
                <p class="text-2xl font-bold text-amber-400 mt-1 font-mono">{{ ($candidatesStats['in_process'] ?? 0) + ($candidatesStats['visa_stage'] ?? 0) }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">{{ $candidatesStats['visa_stage'] ?? 0 }} At Embassy</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Deployed</p>
                <p class="text-2xl font-bold text-teal-400 mt-1 font-mono">{{ $candidatesStats['deployed'] ?? 0 }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Travel Completed</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Currency</p>
                <p class="text-2xl font-bold text-violet-400 mt-1 font-mono">{{ $company->country?->currency_code }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">{{ $company->country?->name }}</p>
            </div>
        </div>

        <!-- Information Dossier -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left 2 Cols: Contact & Official Details -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl">
                    <h2 class="text-sm font-semibold text-white border-b border-slate-800/80 pb-2 mb-4">Employer Official Information</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <dt class="text-slate-400 font-medium">Destination Country</dt>
                            <dd class="text-white font-medium mt-1 flex items-center space-x-1.5">
                                <span class="font-mono text-indigo-400 font-bold bg-slate-800 px-1.5 py-0.5 rounded">{{ $company->country?->iso_code }}</span>
                                <span>{{ $company->country?->name }}</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-slate-400 font-medium">City / Location</dt>
                            <dd class="text-white mt-1">{{ $company->city ?? 'Not specified' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400 font-medium">Commercial Registration / License</dt>
                            <dd class="text-slate-200 font-mono mt-1">{{ $company->registration_number ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400 font-medium">Key HR Representative</dt>
                            <dd class="text-white font-medium mt-1">{{ $company->contact_person ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400 font-medium">Contact Phone / WhatsApp</dt>
                            <dd class="text-slate-200 font-mono mt-1">{{ $company->contact_phone ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400 font-medium">Official Contact Email</dt>
                            <dd class="text-indigo-400 mt-1">
                                @if($company->contact_email)
                                    <a href="mailto:{{ $company->contact_email }}" class="hover:underline">{{ $company->contact_email }}</a>
                                @else
                                    —
                                @endif
                            </dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-slate-400 font-medium">Website</dt>
                            <dd class="text-indigo-400 mt-1">
                                @if($company->website)
                                    <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer" class="hover:underline flex items-center space-x-1">
                                        <span>{{ $company->website }}</span>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                @else
                                    —
                                @endif
                            </dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-slate-400 font-medium">Overseas Office Address</dt>
                            <dd class="text-slate-300 mt-1">{{ $company->address ?? 'Not recorded' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Right 1 Col: Meta & Internal Notes -->
            <div class="space-y-6">
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl">
                    <h2 class="text-sm font-semibold text-white border-b border-slate-800/80 pb-2 mb-4">Contract Terms & Notes</h2>
                    <div class="space-y-4 text-xs">
                        <div>
                            <p class="text-slate-400 font-medium mb-1">Payment & Terms Notes</p>
                            <div class="bg-slate-950/70 border border-slate-800 rounded-xl p-3 text-slate-300 whitespace-pre-wrap">
                                {{ $company->notes ?? 'No internal remarks or payment conditions recorded.' }}
                            </div>
                        </div>
                        <div class="border-t border-slate-800/80 pt-3 space-y-2 text-slate-400">
                            <p class="flex justify-between">
                                <span>Registered:</span>
                                <span class="text-slate-200 font-mono">{{ $company->created_at->format('M d, Y') }}</span>
                            </p>
                            <p class="flex justify-between">
                                <span>Registered By:</span>
                                <span class="text-slate-200">{{ $company->creator?->name ?? 'System' }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Demands & Lots Under This Company -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-white tracking-tight">Demand Lots & Pre-Approvals</h2>
                    <p class="text-xs text-slate-400">All recruitment quotas, government lot numbers, and trade vacancies for {{ $company->name }}.</p>
                </div>
                @if(auth()->user()->hasRole(['superuser', 'head', 'pro']))
                <a href="{{ route('demands.create', ['company_id' => $company->id]) }}"
                    class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-semibold bg-indigo-600/20 text-indigo-300 hover:bg-indigo-600/30 border border-indigo-500/30 transition">
                    + Add Demand Lot
                </a>
                @endif
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-950/60 border-b border-slate-800/80 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3.5">Demand Code / Lot No.</th>
                                <th class="px-6 py-3.5">Project Title</th>
                                <th class="px-6 py-3.5">Trades & Positions</th>
                                <th class="px-6 py-3.5">Quota & Enrollment</th>
                                <th class="px-6 py-3.5">Validity Dates</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60 text-slate-300">
                            @forelse($company->demands as $demand)
                                <tr class="hover:bg-slate-800/30 transition">
                                    <td class="px-6 py-4">
                                        <div class="space-y-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-mono font-bold bg-amber-500/10 text-amber-300 border border-amber-500/20">
                                                Lot #{{ $demand->lot_number }}
                                            </span>
                                            <p class="text-[11px] font-mono text-slate-400">{{ $demand->demand_code }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('demands.show', $demand) }}" class="font-semibold text-white hover:text-indigo-400 transition">
                                            {{ $demand->title }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($demand->demandJobs as $job)
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] bg-slate-800 text-slate-300 border border-slate-700">
                                                    {{ $job->job_title }} ({{ $job->candidates_count ?? 0 }}/{{ $job->quota }})
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $demandFilled = $demand->candidates_count ?? 0;
                                            $demandPct = $demand->total_quota > 0 ? min(100, round(($demandFilled / $demand->total_quota) * 100)) : 0;
                                        @endphp
                                        <div class="space-y-1.5 min-w-[120px]">
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="font-mono font-bold text-white">{{ $demandFilled }} <span class="text-slate-400 font-normal">/ {{ $demand->total_quota }}</span></span>
                                                <span class="font-mono text-[10px] font-bold {{ $demandPct >= 100 ? 'text-amber-400' : 'text-emerald-400' }}">{{ $demandPct }}%</span>
                                            </div>
                                            <div class="w-full bg-slate-950 rounded-full h-1.5 border border-slate-800 overflow-hidden">
                                                <div class="h-1.5 rounded-full {{ $demandPct >= 100 ? 'bg-amber-400' : 'bg-emerald-500' }}" style="width: {{ $demandPct }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-400">
                                        @if($demand->expiry_date)
                                            <p class="font-mono {{ $demand->isExpired() ? 'text-rose-400 font-semibold' : 'text-slate-300' }}">
                                                Exp: {{ $demand->expiry_date->format('M d, Y') }}
                                            </p>
                                        @else
                                            <p class="text-slate-500 font-mono">No expiry</p>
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
                                        <a href="{{ route('candidates.create', ['demand_id' => $demand->id]) }}"
                                            class="inline-flex items-center px-2 py-1 rounded-lg bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-300 border border-emerald-500/30 text-xs font-semibold transition"
                                            title="Register Candidate into Lot #{{ $demand->lot_number }}">
                                            + Candidate
                                        </a>
                                        <a href="{{ route('demands.show', $demand) }}"
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs transition">
                                            View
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
                                    <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                        No demand lots issued by this employer yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Candidates Enrolled Under This Employer -->
        <div class="space-y-4" x-data="{
            filterStage: 'all',
            searchQuery: '',
            matches(cand) {
                const q = this.searchQuery.toLowerCase().trim();
                const matchStage = this.filterStage === 'all' || cand.status === this.filterStage;
                if (!matchStage) return false;
                if (!q) return true;
                return (cand.name || '').toLowerCase().includes(q) ||
                       (cand.code || '').toLowerCase().includes(q) ||
                       (cand.passport || '').toLowerCase().includes(q) ||
                       (cand.lot || '').toLowerCase().includes(q) ||
                       (cand.trade || '').toLowerCase().includes(q);
            }
        }">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <div class="flex items-center space-x-2">
                        <h2 class="text-base font-bold text-white tracking-tight">Candidate Roster</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 font-mono">
                            {{ $totalCandidates }} Enrolled
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Recruited manpower currently assigned, processing, or deployed for {{ $company->name }}.</p>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('candidates.create', ['company_id' => $company->id]) }}"
                        class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white shadow-lg shadow-emerald-600/20 transition">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        + Register Candidate
                    </a>
                </div>
            </div>

            <!-- Filters Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-900/60 border border-slate-800/80 p-3 rounded-2xl">
                <!-- Stage Pills -->
                <div class="flex items-center space-x-1.5 overflow-x-auto text-xs pb-1 sm:pb-0">
                    <button type="button" @click="filterStage = 'all'"
                        :class="filterStage === 'all' ? 'bg-indigo-600 text-white shadow font-semibold' : 'bg-slate-800/80 text-slate-400 hover:text-white'"
                        class="px-3 py-1.5 rounded-xl transition text-xs shrink-0">
                        All ({{ $totalCandidates }})
                    </button>
                    <button type="button" @click="filterStage = 'registered'"
                        :class="filterStage === 'registered' ? 'bg-indigo-600 text-white shadow font-semibold' : 'bg-slate-800/80 text-slate-400 hover:text-white'"
                        class="px-3 py-1.5 rounded-xl transition text-xs shrink-0">
                        Registered ({{ $candidatesStats['registered'] ?? 0 }})
                    </button>
                    <button type="button" @click="filterStage = 'in_process'"
                        :class="filterStage === 'in_process' ? 'bg-indigo-600 text-white shadow font-semibold' : 'bg-slate-800/80 text-slate-400 hover:text-white'"
                        class="px-3 py-1.5 rounded-xl transition text-xs shrink-0">
                        In Process ({{ $candidatesStats['in_process'] ?? 0 }})
                    </button>
                    <button type="button" @click="filterStage = 'visa_stage'"
                        :class="filterStage === 'visa_stage' ? 'bg-indigo-600 text-white shadow font-semibold' : 'bg-slate-800/80 text-slate-400 hover:text-white'"
                        class="px-3 py-1.5 rounded-xl transition text-xs shrink-0">
                        Visa Stage ({{ $candidatesStats['visa_stage'] ?? 0 }})
                    </button>
                    <button type="button" @click="filterStage = 'deployed'"
                        :class="filterStage === 'deployed' ? 'bg-indigo-600 text-white shadow font-semibold' : 'bg-slate-800/80 text-slate-400 hover:text-white'"
                        class="px-3 py-1.5 rounded-xl transition text-xs shrink-0">
                        Deployed ({{ $candidatesStats['deployed'] ?? 0 }})
                    </button>
                </div>

                <!-- Instant Search Input -->
                <div class="relative w-full sm:w-64">
                    <input type="text" x-model="searchQuery" placeholder="Filter by name, passport, lot, trade..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl pl-8 pr-3 py-1.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    <svg class="w-3.5 h-3.5 text-slate-500 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-950/60 border-b border-slate-800/80 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3.5">Candidate</th>
                                <th class="px-6 py-3.5">Passport No.</th>
                                <th class="px-6 py-3.5">Demand Lot & Trade</th>
                                <th class="px-6 py-3.5">Lifecycle Stage</th>
                                <th class="px-6 py-3.5">Medical</th>
                                <th class="px-6 py-3.5">Assigned PRO</th>
                                <th class="px-6 py-3.5">Enrolled Date</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60 text-slate-300">
                            @forelse($company->candidates as $candidate)
                                @php
                                    $inProcessStages = ['shortlisted', 'interview', 'selected'];
                                    $visaStages = ['visa_applied', 'visa_received'];
                                    $computedStage = in_array($candidate->status, $inProcessStages) ? 'in_process' : (in_array($candidate->status, $visaStages) ? 'visa_stage' : $candidate->status);
                                @endphp
                                <tr x-show="matches({
                                    status: '{{ $computedStage }}',
                                    name: '{{ addslashes($candidate->full_name) }}',
                                    code: '{{ $candidate->candidate_code }}',
                                    passport: '{{ $candidate->passport_number }}',
                                    lot: '{{ $candidate->demand?->lot_number }}',
                                    trade: '{{ addslashes($candidate->demandJob?->job_title ?? '') }}'
                                })" class="hover:bg-slate-800/30 transition">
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
                                    <td class="px-6 py-4">
                                        <div>
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-mono font-bold bg-amber-500/10 text-amber-300 border border-amber-500/20">
                                                Lot #{{ $candidate->demand?->lot_number ?? 'General' }}
                                            </span>
                                            <p class="text-xs text-slate-200 mt-0.5 font-medium">
                                                {{ $candidate->demandJob?->job_title ?? 'General Worker' }}
                                            </p>
                                        </div>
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
                                    <td colspan="8" class="px-6 py-10 text-center">
                                        <div class="max-w-xs mx-auto text-center space-y-2">
                                            <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 mx-auto">
                                                👥
                                            </div>
                                            <p class="text-xs text-slate-400">No candidates enrolled under this employer yet.</p>
                                            <a href="{{ route('candidates.create', ['company_id' => $company->id]) }}"
                                                class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition">
                                                + Register First Candidate
                                            </a>
                                        </div>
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
