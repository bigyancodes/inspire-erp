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
            
            <div class="flex items-center space-x-2">
                @if(auth()->user()->hasRole(['superuser', 'head', 'pro']))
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

        <!-- Metric Badges -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Approved Quota</p>
                <p class="text-2xl font-bold text-indigo-400 mt-1 font-mono">{{ $demand->total_quota }} <span class="text-xs text-slate-400 font-sans">workers</span></p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Trade Categories</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $demand->demandJobs->count() }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Basic Wage Range</p>
                <p class="text-lg font-bold text-emerald-400 mt-1 font-mono">
                    {{ number_format($demand->demandJobs->min('basic_salary'), 0) }} - {{ number_format($demand->demandJobs->max('basic_salary'), 0) }}
                    <span class="text-xs text-slate-400">{{ $demand->currency }}</span>
                </p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Lot Status / Expiry</p>
                @if($demand->expiry_date)
                    <p class="text-sm font-bold {{ $demand->isExpired() ? 'text-rose-400' : 'text-amber-400' }} mt-1 font-mono">
                        {{ $demand->expiry_date->format('M d, Y') }}
                        <span class="text-xs font-normal text-slate-400 block">({{ $demand->isExpired() ? 'Expired' : $demand->expiry_date->diffForHumans() }})</span>
                    </p>
                @else
                    <p class="text-sm font-bold text-slate-400 mt-1">No expiry set</p>
                @endif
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
                                <th class="px-6 py-3.5">Approved Quota</th>
                                <th class="px-6 py-3.5">Basic Salary</th>
                                <th class="px-6 py-3.5">Contract</th>
                                <th class="px-6 py-3.5">Amenities Included</th>
                                <th class="px-6 py-3.5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60 text-slate-300">
                            @foreach($demand->demandJobs as $job)
                                <tr class="hover:bg-slate-800/30 transition">
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-800 text-indigo-300 border border-slate-700">
                                            {{ $job->category?->name ?? 'General' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-white">
                                        {{ $job->job_title }}
                                    </td>
                                    <td class="px-6 py-4 capitalize font-mono text-slate-300">
                                        {{ $job->gender }}
                                    </td>
                                    <td class="px-6 py-4 font-mono">
                                        <span class="text-indigo-400 font-bold text-sm">{{ $job->quota }}</span>
                                        <span class="text-slate-400 text-[11px]">candidates</span>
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>
