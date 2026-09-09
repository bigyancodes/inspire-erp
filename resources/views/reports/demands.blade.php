<x-layouts.app title="Demand Quota Realization Report — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('reports.index') }}" class="text-xs text-slate-400 hover:text-white transition">&larr; Reports Hub</a>
                    <span class="text-xs text-slate-500">•</span>
                    <span class="text-xs text-amber-400 font-mono">Capacity &amp; Fulfillment</span>
                </div>
                <h1 class="text-xl font-bold text-white tracking-tight mt-1">Demand Quota Realization &amp; Fulfillment Report</h1>
            </div>

            <div class="flex items-center space-x-2.5">
                <a href="{{ route('reports.demands.export-csv', request()->query()) }}"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-3.5 py-2 rounded-xl text-xs transition flex items-center shadow-lg shadow-emerald-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export to Excel / CSV
                </a>

                <a href="{{ route('reports.demands.print', request()->query()) }}" target="_blank"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                    <svg class="w-4 h-4 mr-1.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Printable Report
                </a>
            </div>
        </div>

        <!-- Summary KPIs -->
        @php
            $totalDemands = \App\Models\Demand::count();
            $activeDemands = \App\Models\Demand::where('status', \App\Models\Demand::STATUS_ACTIVE)->count();
            $totalQuota = (int) \App\Models\Demand::sum('total_quota');
            $totalDeployed = (int) \App\Models\Candidate::where('status', \App\Models\Candidate::STATUS_DEPLOYED)->whereNotNull('demand_id')->count();
            $realizationRate = $totalQuota > 0 ? round(($totalDeployed / $totalQuota) * 100, 1) : 0;
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Demands</p>
                <p class="text-2xl font-bold text-white mt-1">{{ number_format($totalDemands) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Across all foreign clients</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-emerald-400 uppercase tracking-wider">Active Demands</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1">{{ number_format($activeDemands) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Open for fulfillment</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-amber-400 uppercase tracking-wider">Approved Quota</p>
                <p class="text-2xl font-bold text-amber-400 mt-1">{{ number_format($totalQuota) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Total approved workers</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-cyan-400 uppercase tracking-wider">Total Deployed</p>
                <p class="text-2xl font-bold text-cyan-400 mt-1">{{ number_format($totalDeployed) }}</p>
                <p class="text-[11px] text-slate-400 mt-1">{{ $realizationRate }}% overall realization</p>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <form method="GET" action="{{ route('reports.demands') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Search term -->
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Search Demands</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Lot number, title, employer company..."
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Status</label>
                    <select name="status" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        <option value="">All Statuses</option>
                        @foreach(\App\Models\Demand::STATUSES as $val => $label)
                            <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Actions -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 rounded-xl text-xs transition">
                        Apply Filter
                    </button>
                    <a href="{{ route('reports.demands') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold px-3 py-2 rounded-xl text-xs transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Demands Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-4 border-b border-slate-800/80 flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-300">
                    Demands Found: <span class="text-white">{{ $demands->total() }}</span>
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950/80 text-slate-400 uppercase text-[10px] font-semibold tracking-wider border-b border-slate-800/80">
                        <tr>
                            <th class="p-3.5">Lot / Demand Code</th>
                            <th class="p-3.5">Employer &amp; Country</th>
                            <th class="p-3.5">Demand Title</th>
                            <th class="p-3.5 text-center">Quota</th>
                            <th class="p-3.5 text-center">Selected</th>
                            <th class="p-3.5 text-center">Visa</th>
                            <th class="p-3.5 text-center">Deployed</th>
                            <th class="p-3.5">Fulfillment Rate</th>
                            <th class="p-3.5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-slate-300">
                        @forelse($demands as $demand)
                            @php
                                $quota = (int) $demand->total_quota;
                                $selected = (int) $demand->selected_count;
                                $visa = (int) $demand->visa_count;
                                $deployed = (int) $demand->deployed_count;
                                $pct = $quota > 0 ? min(100, round(($deployed / $quota) * 100)) : 0;
                            @endphp
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="p-3.5 font-mono">
                                    <div class="font-bold text-white">{{ $demand->lot_number ?: $demand->demand_code }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $demand->demand_code }}</div>
                                </td>
                                <td class="p-3.5">
                                    <div class="font-semibold text-white">{{ $demand->company->name ?? '—' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $demand->country->name ?? '—' }}</div>
                                </td>
                                <td class="p-3.5">
                                    <div class="text-white font-medium">{{ $demand->title }}</div>
                                </td>
                                <td class="p-3.5 text-center font-bold text-white">
                                    {{ $quota }}
                                </td>
                                <td class="p-3.5 text-center text-slate-300">
                                    {{ $selected }}
                                </td>
                                <td class="p-3.5 text-center text-amber-400 font-medium">
                                    {{ $visa }}
                                </td>
                                <td class="p-3.5 text-center font-bold text-cyan-400">
                                    {{ $deployed }}
                                </td>
                                <td class="p-3.5 w-40">
                                    <div class="flex items-center justify-between text-[11px] mb-1">
                                        <span class="font-mono text-slate-400">{{ $deployed }}/{{ $quota }}</span>
                                        <span class="font-bold {{ $pct >= 100 ? 'text-emerald-400' : ($pct >= 50 ? 'text-cyan-400' : 'text-slate-400') }}">{{ $pct }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-800 rounded-full h-1.5 overflow-hidden">
                                        <div class="h-1.5 rounded-full {{ $pct >= 100 ? 'bg-emerald-500' : ($pct >= 50 ? 'bg-cyan-500' : 'bg-indigo-500') }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>
                                <td class="p-3.5 text-center">
                                    @php
                                        $badgeStyles = [
                                            \App\Models\Demand::STATUS_ACTIVE => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                            \App\Models\Demand::STATUS_COMPLETED => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
                                            \App\Models\Demand::STATUS_EXPIRED => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                            \App\Models\Demand::STATUS_CANCELLED => 'bg-rose-500/10 text-rose-400 border-rose-500/20',
                                        ];
                                    @endphp
                                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold border {{ $badgeStyles[$demand->status] ?? 'bg-slate-800 text-slate-400 border-slate-700' }}">
                                        {{ \App\Models\Demand::STATUSES[$demand->status] ?? ucfirst($demand->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="p-8 text-center text-slate-500">
                                    No demand records found matching filter criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($demands->hasPages())
                <div class="p-4 border-t border-slate-800/80">
                    {{ $demands->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
