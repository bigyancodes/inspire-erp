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
            <div class="flex items-center space-x-2">
                @if(auth()->user()->hasRole(['superuser', 'head', 'pro']))
                <a href="{{ route('demands.create', ['company_id' => $company->id]) }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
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
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Demands</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $company->demands->count() }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Active Lots</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1">{{ $activeLotsCount }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Approved Quota</p>
                <p class="text-2xl font-bold text-indigo-400 mt-1">{{ $totalQuota }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Destination Currency</p>
                <p class="text-2xl font-bold text-amber-400 mt-1 font-mono">{{ $company->country?->currency_code }}</p>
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
                                <th class="px-6 py-3.5">Total Quota</th>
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
                                                    {{ $job->job_title }} ({{ $job->quota }})
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-mono font-bold text-indigo-400 text-sm">{{ $demand->total_quota }}</span>
                                        <span class="text-slate-400 text-[11px]">workers</span>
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
                                        <a href="{{ route('demands.show', $demand) }}"
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs transition">
                                            View Dossier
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
    </div>
</x-layouts.app>
