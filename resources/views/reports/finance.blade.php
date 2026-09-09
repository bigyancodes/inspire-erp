<x-layouts.app title="Financial Revenue & Expense Audit Report — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('reports.index') }}" class="text-xs text-slate-400 hover:text-white transition">&larr; Reports Hub</a>
                    <span class="text-xs text-slate-500">•</span>
                    <span class="text-xs text-emerald-400 font-mono">Ledger &amp; Profitability</span>
                </div>
                <h1 class="text-xl font-bold text-white tracking-tight mt-1">Financial Revenue, Expense &amp; Margin Audit Report</h1>
            </div>

            <div class="flex items-center space-x-2.5">
                <a href="{{ route('reports.finance.export-csv', request()->query()) }}"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-3.5 py-2 rounded-xl text-xs transition flex items-center shadow-lg shadow-emerald-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export to Excel / CSV
                </a>

                <a href="{{ route('reports.finance.print', request()->query()) }}" target="_blank"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                    <svg class="w-4 h-4 mr-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Printable Statement
                </a>
            </div>
        </div>

        <!-- Summary KPIs -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-semibold text-emerald-400 uppercase tracking-wider">Gross Collections</p>
                <p class="text-2xl font-bold text-white mt-2 font-mono">NPR {{ number_format($totalRevenue, 2) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Realized candidate payments</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-semibold text-rose-400 uppercase tracking-wider">Approved Expenses</p>
                <p class="text-2xl font-bold text-rose-400 mt-2 font-mono">NPR {{ number_format($totalExpenses, 2) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Operational &amp; candidate costs</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-semibold uppercase tracking-wider {{ $netSurplus >= 0 ? 'text-cyan-400' : 'text-rose-400' }}">Net Operating Surplus</p>
                <p class="text-2xl font-bold mt-2 font-mono {{ $netSurplus >= 0 ? 'text-white' : 'text-rose-400' }}">
                    NPR {{ number_format($netSurplus, 2) }}
                </p>
                @php
                    $marginPct = $totalRevenue > 0 ? round(($netSurplus / $totalRevenue) * 100, 1) : 0;
                @endphp
                <p class="text-[11px] text-slate-400 mt-1">{{ $marginPct }}% net margin</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-semibold text-amber-400 uppercase tracking-wider">Receivables Due</p>
                <p class="text-2xl font-bold text-amber-400 mt-2 font-mono">NPR {{ number_format($receivablesDue, 2) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Outstanding candidate balances</p>
            </div>
        </div>

        <!-- Date Range Filter -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <form method="GET" action="{{ route('reports.finance') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Start Date -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                </div>

                <!-- End Date -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Date To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                </div>

                <!-- Quick Presets -->
                <div class="flex items-end space-x-1.5">
                    <a href="{{ route('reports.finance', ['date_from' => now()->startOfMonth()->toDateString(), 'date_to' => now()->toDateString()]) }}"
                        class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-2.5 py-2 rounded-xl text-[11px] font-medium transition">
                        This Month
                    </a>
                    <a href="{{ route('reports.finance', ['date_from' => now()->startOfYear()->toDateString(), 'date_to' => now()->toDateString()]) }}"
                        class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-2.5 py-2 rounded-xl text-[11px] font-medium transition">
                        This Year
                    </a>
                    <a href="{{ route('reports.finance') }}"
                        class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-2.5 py-2 rounded-xl text-[11px] font-medium transition">
                        All Time
                    </a>
                </div>

                <!-- Submit Button -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 rounded-xl text-xs transition">
                        Filter Audit Ledger
                    </button>
                </div>
            </form>
        </div>

        <!-- Breakdown Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Collections by Fee Type -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <h3 class="text-xs font-bold text-white uppercase tracking-wider mb-3">Collections by Fee Classification</h3>
                <div class="space-y-3">
                    @forelse($feeTypeBreakdown as $fee)
                        @php
                            $pct = $totalRevenue > 0 ? round(($fee->total / $totalRevenue) * 100, 1) : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-300 font-medium">
                                    {{ \App\Models\CandidatePayment::PAYMENT_TYPES[$fee->payment_type] ?? ucfirst(str_replace('_', ' ', $fee->payment_type)) }}
                                    <span class="text-[10px] text-slate-500">({{ $fee->count }} receipts)</span>
                                </span>
                                <span class="font-mono text-emerald-400 font-semibold">NPR {{ number_format($fee->total, 2) }} ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full bg-slate-800 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 py-4 text-center">No fee collections recorded in this timeframe.</p>
                    @endforelse
                </div>
            </div>

            <!-- Expenses by Category -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <h3 class="text-xs font-bold text-white uppercase tracking-wider mb-3">Expenditures by Expense Category</h3>
                <div class="space-y-3">
                    @forelse($categoryBreakdown as $cat)
                        @php
                            $amt = (float) ($cat->expenses_sum_amount ?? 0);
                            $pct = $totalExpenses > 0 ? round(($amt / $totalExpenses) * 100, 1) : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-300 font-medium">
                                    {{ $cat->name }}
                                    <span class="text-[10px] text-slate-500">({{ ucfirst($cat->applicable_to) }})</span>
                                </span>
                                <span class="font-mono text-rose-400 font-semibold">NPR {{ number_format($amt, 2) }} ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full bg-slate-800 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-rose-500 h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 py-4 text-center">No expenses recorded in this timeframe.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Collections by Payment Method Strip -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <h3 class="text-xs font-bold text-white uppercase tracking-wider mb-3">Collections by Payment Channel / Instrument</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @forelse($methodBreakdown as $method)
                    <div class="bg-slate-950/60 border border-slate-800 rounded-xl p-3">
                        <span class="text-[10px] text-slate-400 uppercase font-semibold block">
                            {{ \App\Models\CandidatePayment::PAYMENT_METHODS[$method->payment_method] ?? ucfirst(str_replace('_', ' ', $method->payment_method)) }}
                        </span>
                        <span class="text-sm font-bold font-mono text-white block mt-1">NPR {{ number_format($method->total, 2) }}</span>
                        <span class="text-[10px] text-slate-500 block mt-0.5">{{ $method->count }} transactions</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 col-span-4 py-2 text-center">No payment channels recorded.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
