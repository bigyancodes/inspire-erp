<x-layouts.app title="PRO Sourcing & Performance Report — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('reports.index') }}" class="text-xs text-slate-400 hover:text-white transition">&larr; Reports Hub</a>
                    <span class="text-xs text-slate-500">•</span>
                    <span class="text-xs text-purple-400 font-mono">Agent Intelligence</span>
                </div>
                <h1 class="text-xl font-bold text-white tracking-tight mt-1">PRO Sourcing &amp; Commission Performance Report</h1>
            </div>

            <div class="flex items-center space-x-2.5">
                <a href="{{ route('reports.pro-performance.export-csv', request()->query()) }}"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-3.5 py-2 rounded-xl text-xs transition flex items-center shadow-lg shadow-emerald-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export to Excel / CSV
                </a>

                <a href="{{ route('reports.pro-performance.print', request()->query()) }}" target="_blank"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                    <svg class="w-4 h-4 mr-1.5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Printable Report
                </a>
            </div>
        </div>

        <!-- Summary KPIs -->
        @php
            $totPros = $pros->count();
            $totSourced = $pros->sum('total_sourced');
            $totDeployed = $pros->sum('total_deployed');
            $totEarned = $pros->sum('commissions_earned');
            $totPaid = $pros->sum('commissions_paid');
            $overallConv = $totSourced > 0 ? round(($totDeployed / $totSourced) * 100, 1) : 0;
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Active PROs</p>
                <p class="text-2xl font-bold text-white mt-1">{{ number_format($totPros) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Field agents</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-indigo-400 uppercase tracking-wider">Total Sourced</p>
                <p class="text-2xl font-bold text-indigo-400 mt-1">{{ number_format($totSourced) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Referred candidates</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-cyan-400 uppercase tracking-wider">Total Deployed</p>
                <p class="text-2xl font-bold text-cyan-400 mt-1">{{ number_format($totDeployed) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">{{ $overallConv }}% overall conversion</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-purple-400 uppercase tracking-wider">Commissions Earned</p>
                <p class="text-xl font-bold text-purple-400 mt-1 font-mono">NPR {{ number_format($totEarned, 2) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Approved &amp; Paid</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-emerald-400 uppercase tracking-wider">Commissions Paid</p>
                <p class="text-xl font-bold text-emerald-400 mt-1 font-mono">NPR {{ number_format($totPaid, 2) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">NPR {{ number_format($pros->sum('commissions_pending'), 2) }} pending</p>
            </div>
        </div>

        <!-- PRO Scorecard Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-4 border-b border-slate-800/80 flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-300">
                    Agent Sourcing &amp; Commission Performance Scorecards ({{ $pros->count() }} Registered PROs)
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950/80 text-slate-400 uppercase text-[10px] font-semibold tracking-wider border-b border-slate-800/80">
                        <tr>
                            <th class="p-3.5">PRO / Agent</th>
                            <th class="p-3.5 text-center">Sourced</th>
                            <th class="p-3.5 text-center">Selected</th>
                            <th class="p-3.5 text-center">Visa Stage</th>
                            <th class="p-3.5 text-center">Deployed</th>
                            <th class="p-3.5">Conversion</th>
                            <th class="p-3.5 text-right">Earned Comm.</th>
                            <th class="p-3.5 text-right">Paid Comm.</th>
                            <th class="p-3.5 text-right">Pending Comm.</th>
                            <th class="p-3.5 text-center">Tier</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-slate-300">
                        @forelse($pros as $pro)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="p-3.5">
                                    <div class="font-bold text-white">{{ $pro->name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $pro->email }} @if($pro->phone) • {{ $pro->phone }} @endif</div>
                                </td>
                                <td class="p-3.5 text-center font-bold text-white">
                                    {{ $pro->total_sourced }}
                                </td>
                                <td class="p-3.5 text-center text-slate-300">
                                    {{ $pro->total_selected }}
                                </td>
                                <td class="p-3.5 text-center text-amber-400 font-medium">
                                    {{ $pro->total_visa }}
                                </td>
                                <td class="p-3.5 text-center font-bold text-cyan-400">
                                    {{ $pro->total_deployed }}
                                </td>
                                <td class="p-3.5 w-36">
                                    <div class="flex items-center justify-between text-[11px] mb-1">
                                        <span class="font-mono text-slate-400">{{ $pro->total_deployed }}/{{ $pro->total_sourced }}</span>
                                        <span class="font-bold {{ $pro->conversion_rate >= 20 ? 'text-emerald-400' : 'text-slate-400' }}">{{ $pro->conversion_rate }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-800 rounded-full h-1.5 overflow-hidden">
                                        <div class="h-1.5 rounded-full {{ $pro->conversion_rate >= 20 ? 'bg-emerald-500' : 'bg-purple-500' }}" style="width: {{ min(100, $pro->conversion_rate) }}%"></div>
                                    </div>
                                </td>
                                <td class="p-3.5 text-right font-mono font-bold text-white">
                                    NPR {{ number_format($pro->commissions_earned, 2) }}
                                </td>
                                <td class="p-3.5 text-right font-mono text-emerald-400">
                                    NPR {{ number_format($pro->commissions_paid, 2) }}
                                </td>
                                <td class="p-3.5 text-right font-mono font-semibold {{ $pro->commissions_pending > 0 ? 'text-amber-400' : 'text-slate-500' }}">
                                    NPR {{ number_format($pro->commissions_pending, 2) }}
                                </td>
                                <td class="p-3.5 text-center">
                                    @if($pro->total_deployed >= 10)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                            Top Performer
                                        </span>
                                    @elseif($pro->total_sourced > 0)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                            Active
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-800 text-slate-400 border border-slate-700">
                                            Dormant
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="p-8 text-center text-slate-500">
                                    No PRO agent records registered in the system.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
