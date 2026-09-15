<x-layouts.app title="Candidate Management & Registration — Overseas Recruitment">
    <div class="space-y-6 max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Candidate Management</h1>
                <p class="text-xs text-slate-400 mt-0.5">Register overseas job aspirants, verify passport credentials, assign demand quotas, and track recruitment progress.</p>
            </div>
            <div class="flex items-center space-x-2">
                @if(auth()->user()->hasRole(['superuser', 'head', 'pro', 'reception', 'documentation']))
                <a href="{{ route('candidates.create') }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Register New Candidate
                </a>
                @endif
            </div>
        </div>

        <!-- Overview Metric Badges -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Candidates</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">New Registrations</p>
                <p class="text-2xl font-bold text-blue-400 mt-1">{{ $stats['registered'] }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">In Process / Selected</p>
                <p class="text-2xl font-bold text-amber-400 mt-1">{{ $stats['in_process'] }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Visa Processing</p>
                <p class="text-2xl font-bold text-purple-400 mt-1">{{ $stats['visa_stage'] }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 col-span-2 sm:col-span-1">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Successfully Deployed</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1">{{ $stats['deployed'] }}</p>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
            <form method="GET" action="{{ route('candidates.index') }}" class="grid grid-cols-1 sm:grid-cols-6 gap-3">
                <div class="sm:col-span-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Name, Passport #, Code, Phone, District..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <select name="status" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-300 focus:outline-none focus:border-indigo-500">
                        <option value="">All Lifecycle Stages</option>
                        @foreach(\App\Models\Candidate::STATUSES as $val => $label)
                            <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select name="medical_status" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-300 focus:outline-none focus:border-indigo-500">
                        <option value="">All Medicals</option>
                        <option value="fit" {{ request('medical_status') === 'fit' ? 'selected' : '' }}>Fit</option>
                        <option value="pending" {{ request('medical_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="unfit" {{ request('medical_status') === 'unfit' ? 'selected' : '' }}>Unfit</option>
                    </select>
                </div>

                <div>
                    <select name="demand_id" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-300 focus:outline-none focus:border-indigo-500">
                        <option value="">All Demand Lots</option>
                        @foreach($demands as $demand)
                            <option value="{{ $demand->id }}" {{ request('demand_id') == $demand->id ? 'selected' : '' }}>
                                Lot #{{ $demand->lot_number }} — {{ Str::limit($demand->title, 22) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center space-x-2">
                    <button type="submit"
                        class="flex-1 bg-slate-800 hover:bg-slate-700 text-white rounded-xl py-2 px-3 text-xs font-semibold transition text-center">
                        Filter
                    </button>
                    @if(request()->anyFilled(['q', 'status', 'medical_status', 'demand_id', 'pro_id', 'experience_type']))
                        <a href="{{ route('candidates.index') }}"
                            class="bg-rose-950/40 hover:bg-rose-900/60 text-rose-400 border border-rose-800/40 rounded-xl py-2 px-3 text-xs font-semibold transition text-center" title="Reset Filters">
                            ✕
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Candidates Table Card -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 text-slate-400 text-[11px] uppercase tracking-wider font-semibold border-b border-slate-800/80">
                        <tr>
                            <th class="py-3 px-4">Candidate / Code</th>
                            <th class="py-3 px-4">Passport Details</th>
                            <th class="py-3 px-4">Contact & Location</th>
                            <th class="py-3 px-4">Recruitment Assignment</th>
                            <th class="py-3 px-4">Assigned PRO</th>
                            <th class="py-3 px-4">Medical</th>
                            <th class="py-3 px-4">Stage Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($candidates as $candidate)
                            <tr class="hover:bg-slate-800/30 transition group">
                                <!-- Candidate / Code -->
                                <td class="py-3 px-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-9 h-9 rounded-xl bg-indigo-950/60 border border-indigo-700/40 text-indigo-400 font-bold flex items-center justify-center text-xs shrink-0">
                                            {{ strtoupper(substr($candidate->first_name, 0, 1) . substr($candidate->last_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('candidates.show', $candidate) }}" class="font-semibold text-white hover:text-indigo-400 transition">
                                                {{ $candidate->full_name }}
                                            </a>
                                            <div class="flex items-center space-x-2 text-[10px] text-slate-400 mt-0.5">
                                                <span class="font-mono bg-slate-800/80 px-1 rounded text-slate-300">{{ $candidate->candidate_code }}</span>
                                                <span>•</span>
                                                <span class="capitalize">{{ $candidate->gender }}</span>
                                                @if($candidate->age)
                                                    <span>•</span>
                                                    <span>{{ $candidate->age }} yrs</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Passport Details -->
                                <td class="py-3 px-4">
                                    <div class="font-mono font-semibold text-slate-200">
                                        {{ $candidate->passport_number }}
                                    </div>
                                    <div class="mt-1 flex items-center space-x-1.5">
                                        @php $validity = $candidate->passport_validity_status; @endphp
                                        @if($validity === 'valid')
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                                Valid (Exp: {{ $candidate->passport_expiry_date?->format('M Y') ?? 'N/A' }})
                                            </span>
                                        @elseif($validity === 'expiring_soon')
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                                Expiring Soon (<6mo)
                                            </span>
                                        @elseif($validity === 'expired')
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                                Expired
                                            </span>
                                        @else
                                            <span class="text-[10px] text-slate-500">Not Recorded</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Contact & Location -->
                                <td class="py-3 px-4">
                                    <div class="text-slate-200 font-mono">{{ $candidate->phone ?? '—' }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        {{ $candidate->district ?? 'N/A' }}{{ $candidate->province ? ', ' . $candidate->province : '' }}
                                    </div>
                                </td>

                                <!-- Recruitment Assignment -->
                                <td class="py-3 px-4">
                                    @if($candidate->demand)
                                        <div>
                                            <a href="{{ route('demands.show', $candidate->demand) }}" class="font-medium text-indigo-300 hover:underline">
                                                Lot #{{ $candidate->demand->lot_number }}
                                            </a>
                                            <span class="text-[10px] text-slate-400">({{ $candidate->demand->country?->name ?? 'Overseas' }})</span>
                                        </div>
                                        <div class="text-[11px] text-slate-300 mt-0.5">
                                            {{ $candidate->demandJob?->job_title ?? 'General Allocation' }}
                                        </div>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-800 text-slate-400">
                                            Unassigned Pool
                                        </span>
                                    @endif
                                </td>

                                <!-- Assigned PRO -->
                                <td class="py-3 px-4">
                                    @if($candidate->pro)
                                        <div class="text-slate-200 font-medium">{{ $candidate->pro->name }}</div>
                                        <div class="text-[10px] text-slate-500">PRO Officer</div>
                                    @else
                                        <span class="text-slate-500 text-[11px]">Unassigned</span>
                                    @endif
                                </td>

                                <!-- Medical Status -->
                                <td class="py-3 px-4">
                                    @if($candidate->medical_status === 'fit')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            ● Fit
                                        </span>
                                    @elseif($candidate->medical_status === 'unfit')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                            ● Unfit
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-800 text-slate-400">
                                            ○ Pending
                                        </span>
                                    @endif
                                </td>

                                <!-- Stage Status -->
                                <td class="py-3 px-4">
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
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold border {{ $style }}">
                                        {{ \App\Models\Candidate::STATUSES[$candidate->status] ?? ucfirst($candidate->status) }}
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end space-x-1">
                                        <a href="{{ route('candidates.show', $candidate) }}"
                                            class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition" title="View Dossier">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        @if(auth()->user()->hasRole(['superuser', 'head', 'pro', 'reception', 'documentation']))
                                        <a href="{{ route('candidates.edit', $candidate) }}"
                                            class="p-1.5 text-slate-400 hover:text-indigo-400 hover:bg-slate-800 rounded-lg transition" title="Edit Profile">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        @endif

                                        @if(auth()->user()->hasRole(['superuser', 'head']))
                                        <form method="POST" action="{{ route('candidates.destroy', $candidate) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete candidate record {{ $candidate->candidate_code }} ({{ $candidate->full_name }})?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-400 hover:bg-slate-800 rounded-lg transition" title="Delete Record">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center space-y-3">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-800/80 flex items-center justify-center text-slate-500">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-medium text-slate-300">No candidates found matching criteria</p>
                                        <p class="text-xs text-slate-500 max-w-sm">Try clearing active search filters or register a new candidate.</p>
                                        @if(auth()->user()->hasRole(['superuser', 'head', 'pro', 'reception', 'documentation']))
                                            <a href="{{ route('candidates.create') }}" class="mt-2 text-xs font-semibold text-indigo-400 hover:text-indigo-300">
                                                + Register First Candidate
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($candidates->hasPages())
                <div class="p-4 border-t border-slate-800/80 bg-slate-950/40">
                    {{ $candidates->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
