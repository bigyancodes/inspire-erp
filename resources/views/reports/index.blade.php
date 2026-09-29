<x-layouts.app title="Executive Reports &amp; Analytics Hub — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Executive Reports &amp; Analytics Hub</h1>
                <p class="text-xs text-slate-400 mt-0.5">Comprehensive recruitment intelligence, demand quota fulfillment, agent sourcing scorecards, and financial audit statements.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('dashboard') }}"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700/80 px-3 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                    &larr; Workstation Dashboard
                </a>
            </div>
        </div>

        <!-- High-Level Metric Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-3.5 shadow-sm">
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">Total Sourced</span>
                <p class="text-xl font-bold text-white mt-1">{{ number_format($stats['total_candidates']) }}</p>
                <span class="text-[10px] text-slate-500">Registered pool</span>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-3.5 shadow-sm">
                <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-wider block">Deployed Abroad</span>
                <p class="text-xl font-bold text-emerald-400 mt-1">{{ number_format($stats['deployed_candidates']) }}</p>
                <span class="text-[10px] text-slate-500">Departures completed</span>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-3.5 shadow-sm">
                <span class="text-[10px] uppercase font-bold text-sky-400 tracking-wider block">Active Demands</span>
                <p class="text-xl font-bold text-sky-400 mt-1">{{ number_format($stats['active_demands']) }}</p>
                <span class="text-[10px] text-slate-500">Approved lot orders</span>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-3.5 shadow-sm">
                <span class="text-[10px] uppercase font-bold text-amber-400 tracking-wider block">Field Agents (PRO)</span>
                <p class="text-xl font-bold text-amber-400 mt-1">{{ number_format($stats['pros_count']) }}</p>
                <span class="text-[10px] text-slate-500">Active sourcing staff</span>
            </div>

            @php
                $totalQuota = \App\Models\Demand::where('status', \App\Models\Demand::STATUS_ACTIVE)->sum('total_quota');
            @endphp
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-3.5 shadow-sm">
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">Target Quota</span>
                <p class="text-lg font-bold text-white font-mono mt-1">{{ number_format($totalQuota) }}</p>
                <span class="text-[10px] text-slate-500">Active quota targets</span>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-3.5 shadow-sm">
                <span class="text-[10px] uppercase font-bold text-rose-400 tracking-wider block">Total Expenses</span>
                <p class="text-lg font-bold text-rose-400 font-mono mt-1">NPR {{ number_format($stats['total_expenses'], 0) }}</p>
                <span class="text-[10px] text-slate-500">Approved outlays</span>
            </div>
        </div>

        <!-- 4 Core Report Portfolios Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- 1. Candidate Lifecycle & Deployment Report -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-sm hover:border-indigo-500/40 transition flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-white">Candidate Lifecycle &amp; Deployment Report</h3>
                            <span class="text-[10px] text-indigo-400 font-mono uppercase">Operational Dossier</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Granular tracking of all candidates across recruitment milestones (Medical, Visa, FEIMS Labour, Flight). Filter by date, employer, trade, medical fitness, and assigned PRO.
                    </p>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-slate-800/80">
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('reports.candidates.export-csv') }}"
                            class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Excel / CSV
                        </a>
                        <a href="{{ route('reports.candidates.print') }}" target="_blank"
                            class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                            Print / PDF
                        </a>
                    </div>

                    <a href="{{ route('reports.candidates') }}"
                        class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-1.5 rounded-lg text-xs font-semibold transition shadow-md shadow-indigo-600/20">
                        View Report &rarr;
                    </a>
                </div>
            </div>

            <!-- 2. Demand Quota Fulfillment Report -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-sm hover:border-emerald-500/40 transition flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-white">Demand Quota Fulfillment Report</h3>
                            <span class="text-[10px] text-emerald-400 font-mono uppercase">Employer Orders</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Lot-by-lot vacancy fulfillment analytics. Compares government approved quota against candidates selected, visas endorsed, deployed, and remaining unfilled balance.
                    </p>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-slate-800/80">
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('reports.demands.export-csv') }}"
                            class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Excel / CSV
                        </a>
                        <a href="{{ route('reports.demands.print') }}" target="_blank"
                            class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                            Print / PDF
                        </a>
                    </div>

                    <a href="{{ route('reports.demands') }}"
                        class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-1.5 rounded-lg text-xs font-semibold transition shadow-md shadow-emerald-600/20">
                        View Report &rarr;
                    </a>
                </div>
            </div>

            <!-- 3. PRO Performance & Sourcing Scorecard -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-sm hover:border-amber-500/40 transition flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-white">PRO Sourcing &amp; Performance Scorecard</h3>
                            <span class="text-[10px] text-amber-400 font-mono uppercase">Agent Productivity</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Evaluates field sourcing officers by candidates registered, trade interview selection pass rates, visa milestones, and overseas departure conversion ratios.
                    </p>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-slate-800/80">
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('reports.pro-performance.export-csv') }}"
                            class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Excel / CSV
                        </a>
                        <a href="{{ route('reports.pro-performance.print') }}" target="_blank"
                            class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                            Print / PDF
                        </a>
                    </div>

                    <a href="{{ route('reports.pro-performance') }}"
                        class="bg-amber-600 hover:bg-amber-500 text-white px-4 py-1.5 rounded-lg text-xs font-semibold transition shadow-md shadow-amber-600/20">
                        View Report &rarr;
                    </a>
                </div>
            </div>

            <!-- 4. Finance Revenue, Expense & Ledger Report -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-sm hover:border-teal-500/40 transition flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-teal-500/10 border border-teal-500/20 flex items-center justify-center text-teal-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-white">Agency Operational Expenses &amp; Outlays Audit Report</h3>
                            <span class="text-[10px] text-teal-400 font-mono uppercase">Disbursement Audit</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Periodic audit statement showing approved agency outlays, operational disbursements, vendor payments, and categorized office expenses.
                    </p>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-slate-800/80">
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('reports.finance.export-csv') }}"
                            class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Excel / CSV
                        </a>
                        <a href="{{ route('reports.finance.print') }}" target="_blank"
                            class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                            Print / PDF
                        </a>
                    </div>

                    <a href="{{ route('reports.finance') }}"
                        class="bg-teal-600 hover:bg-teal-500 text-white px-4 py-1.5 rounded-lg text-xs font-semibold transition shadow-md shadow-teal-600/20">
                        View Report &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
