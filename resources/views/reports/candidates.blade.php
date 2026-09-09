<x-layouts.app title="Candidate Lifecycle &amp; Deployment Report — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('reports.index') }}" class="text-xs text-slate-400 hover:text-white transition">&larr; Reports Hub</a>
                    <span class="text-xs text-slate-500">•</span>
                    <span class="text-xs text-indigo-400 font-mono">Operational Intelligence</span>
                </div>
                <h1 class="text-xl font-bold text-white tracking-tight mt-1">Candidate Lifecycle &amp; Deployment Report</h1>
            </div>

            <div class="flex items-center space-x-2.5">
                <a href="{{ route('reports.candidates.export-csv', request()->query()) }}"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-3.5 py-2 rounded-xl text-xs transition flex items-center shadow-lg shadow-emerald-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export to Excel / CSV
                </a>

                <a href="{{ route('reports.candidates.print', request()->query()) }}" target="_blank"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                    <svg class="w-4 h-4 mr-1.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Printable Report
                </a>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <form method="GET" action="{{ route('reports.candidates') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <!-- Search term -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Search</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Name, code, passport..."
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Status</label>
                    <select name="status" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        <option value="">All Stages</option>
                        @foreach(\App\Models\Candidate::STATUSES as $val => $label)
                            <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Medical Status -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Medical</label>
                    <select name="medical_status" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        <option value="">All Medicals</option>
                        @foreach(\App\Models\Candidate::MEDICAL_STATUSES as $val => $label)
                            <option value="{{ $val }}" {{ request('medical_status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Demand Lot -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Demand Lot</label>
                    <select name="demand_id" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        <option value="">All Lots</option>
                        @foreach($demands as $demand)
                            <option value="{{ $demand->id }}" {{ request('demand_id') == $demand->id ? 'selected' : '' }}>
                                Lot #{{ $demand->lot_number }} — {{ $demand->company?->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- PRO Agent -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">PRO Agent</label>
                    <select name="pro_id" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        <option value="">All PROs</option>
                        @foreach($pros as $pro)
                            <option value="{{ $pro->id }}" {{ request('pro_id') == $pro->id ? 'selected' : '' }}>{{ $pro->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Action buttons -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 rounded-xl text-xs transition">
                        Filter
                    </button>
                    <a href="{{ route('reports.candidates') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold px-3 py-2 rounded-xl text-xs transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Candidate Report Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/80 text-slate-400 border-b border-slate-800 text-[11px] uppercase tracking-wider font-semibold">
                        <tr>
                            <th class="py-3 px-4">Candidate #</th>
                            <th class="py-3 px-4">Candidate Particulars</th>
                            <th class="py-3 px-4">Recruitment Assignment</th>
                            <th class="py-3 px-4">PRO Agent</th>
                            <th class="py-3 px-4">Lifecycle Status</th>
                            <th class="py-3 px-4">Medical</th>
                            <th class="py-3 px-4 text-right">Agreed (NPR)</th>
                            <th class="py-3 px-4 text-right">Paid (NPR)</th>
                            <th class="py-3 px-4 text-right">Due (NPR)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($candidates as $candidate)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="py-3 px-4 whitespace-nowrap font-mono font-bold text-indigo-400">
                                    <a href="{{ route('candidates.show', $candidate) }}" class="hover:underline">
                                        {{ $candidate->candidate_code }}
                                    </a>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-white">{{ $candidate->full_name }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono">
                                        Passport: {{ $candidate->passport_number }} • {{ $candidate->phone }}
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    @if($candidate->demand)
                                        <div class="font-medium text-white">{{ $candidate->demand->company?->name }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">
                                            Lot #{{ $candidate->demand->lot_number }} • {{ $candidate->demandJob?->job_title ?? 'General' }}
                                        </div>
                                    @else
                                        <span class="text-slate-500 italic">General Pool</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    {{ $candidate->pro?->name ?? 'Direct' }}
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="bg-slate-800 text-slate-300 px-2 py-0.5 rounded text-[10px] font-mono uppercase">
                                        {{ $candidate->status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono uppercase font-semibold
                                        {{ $candidate->medical_status === 'fit' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : ($candidate->medical_status === 'unfit' ? 'bg-rose-500/10 text-rose-400 border border-rose-500/20' : 'bg-slate-800 text-slate-400') }}">
                                        {{ $candidate->medical_status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right font-mono text-white">
                                    {{ number_format($candidate->agreed_amount, 2) }}
                                </td>
                                <td class="py-3 px-4 text-right font-mono font-bold text-emerald-400">
                                    {{ number_format($candidate->totalPaid(), 2) }}
                                </td>
                                <td class="py-3 px-4 text-right font-mono font-bold text-amber-400">
                                    {{ number_format($candidate->balanceDue(), 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-10 text-slate-500">
                                    No candidates found matching the selected report filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($candidates->hasPages())
                <div class="p-4 border-t border-slate-800/80">
                    {{ $candidates->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
