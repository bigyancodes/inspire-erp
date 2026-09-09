<x-layouts.app title="Print Financial Statement — Inspire ERP">
    <div class="max-w-6xl mx-auto space-y-4">
        <!-- Print Trigger Bar -->
        <div class="flex items-center justify-between print:hidden">
            <a href="{{ route('reports.finance', request()->query()) }}" class="text-xs text-slate-400 hover:text-white transition">
                &larr; Back to Interactive Report
            </a>
            <button type="button" onclick="window.print()"
                class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-1.5 rounded-xl text-xs transition shadow-lg shadow-indigo-600/20 flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Print / Save PDF
            </button>
        </div>

        <!-- Printable Document Slip -->
        <div id="printableReport" class="bg-white text-slate-900 rounded-2xl p-8 shadow-2xl border border-slate-200 print:shadow-none print:border-none print:p-2 print:m-0 print:rounded-none">
            <!-- Header -->
            <div class="flex items-start justify-between border-b-2 border-slate-900 pb-4 mb-4">
                <div>
                    <h2 class="text-xl font-black tracking-tight text-slate-950 uppercase">INSPIRE OVERSEAS RECRUITMENT SERVICES</h2>
                    <p class="text-[11px] text-slate-600 font-medium">Govt. Lic. No: 1284/074/075 • Kathmandu, Nepal</p>
                    <p class="text-[11px] text-slate-600">Accounting &amp; Financial Ledger Audit Division</p>
                </div>
                <div class="text-right">
                    <div class="inline-block bg-slate-950 text-white px-3 py-1 text-xs font-black tracking-widest uppercase rounded">
                        FINANCIAL AUDIT STATEMENT
                    </div>
                    <p class="text-[11px] text-slate-600 mt-1">Generated: <strong>{{ now()->format('d M Y, H:i') }}</strong></p>
                </div>
            </div>

            <!-- Summary KPI Strip -->
            <div class="grid grid-cols-4 gap-4 p-3 bg-slate-100 rounded-lg border border-slate-300 text-xs mb-6">
                <div>
                    <span class="text-slate-600 block text-[10px] uppercase font-bold">Gross Collections</span>
                    <span class="text-slate-900 font-black text-sm font-mono">NPR {{ number_format($totalRevenue, 2) }}</span>
                </div>
                <div>
                    <span class="text-slate-600 block text-[10px] uppercase font-bold">Approved Expenses</span>
                    <span class="text-rose-700 font-black text-sm font-mono">NPR {{ number_format($totalExpenses, 2) }}</span>
                </div>
                <div>
                    <span class="text-slate-600 block text-[10px] uppercase font-bold">Net Operating Surplus</span>
                    <span class="font-black text-sm font-mono {{ $netSurplus >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                        NPR {{ number_format($netSurplus, 2) }}
                    </span>
                </div>
                <div>
                    <span class="text-slate-600 block text-[10px] uppercase font-bold">Outstanding Receivables</span>
                    <span class="text-amber-700 font-black text-sm font-mono">NPR {{ number_format($receivablesDue, 2) }}</span>
                </div>
            </div>

            <!-- Collections by Fee Type Table -->
            <div class="mb-6">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 border-b border-slate-300 pb-1 mb-2">
                    1. Collections Realized by Fee Classification
                </h3>
                <table class="w-full text-[10px] text-left">
                    <thead>
                        <tr class="border-b border-slate-300 text-slate-700 uppercase font-bold">
                            <th class="py-1.5">Fee Classification</th>
                            <th class="py-1.5 text-center">Receipt Count</th>
                            <th class="py-1.5 text-right">Realized Amount (NPR)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($feeTypeBreakdown as $fee)
                            <tr>
                                <td class="py-1 font-semibold">{{ \App\Models\CandidatePayment::PAYMENT_TYPES[$fee->payment_type] ?? ucfirst(str_replace('_', ' ', $fee->payment_type)) }}</td>
                                <td class="py-1 text-center font-mono">{{ $fee->count }}</td>
                                <td class="py-1 text-right font-mono font-bold">{{ number_format($fee->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-2 text-center text-slate-400">No collection records in this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="border-t-2 border-slate-900 font-bold bg-slate-50">
                        <tr>
                            <td class="py-1.5 uppercase">Subtotal Collections:</td>
                            <td class="py-1.5 text-center font-mono">{{ $feeTypeBreakdown->sum('count') }}</td>
                            <td class="py-1.5 text-right font-mono">NPR {{ number_format($totalRevenue, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Expenses by Category Table -->
            <div class="mb-6">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 border-b border-slate-300 pb-1 mb-2">
                    2. Approved Operational &amp; Candidate Expenditures
                </h3>
                <table class="w-full text-[10px] text-left">
                    <thead>
                        <tr class="border-b border-slate-300 text-slate-700 uppercase font-bold">
                            <th class="py-1.5">Expense Category</th>
                            <th class="py-1.5">Scope / Applicable To</th>
                            <th class="py-1.5 text-right">Expenditure (NPR)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($categoryBreakdown as $cat)
                            <tr>
                                <td class="py-1 font-semibold">{{ $cat->name }}</td>
                                <td class="py-1 capitalize text-slate-600">{{ $cat->applicable_to }}</td>
                                <td class="py-1 text-right font-mono font-bold text-rose-700">{{ number_format($cat->expenses_sum_amount ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-2 text-center text-slate-400">No expense vouchers in this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="border-t-2 border-slate-900 font-bold bg-slate-50">
                        <tr>
                            <td colspan="2" class="py-1.5 text-right uppercase">Subtotal Expenditures:</td>
                            <td class="py-1.5 text-right font-mono text-rose-700">NPR {{ number_format($totalExpenses, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Net Calculation Summary -->
            <div class="border-2 border-slate-900 p-3 rounded-lg flex justify-between items-center text-xs font-bold mb-8">
                <span class="uppercase tracking-wider">NET OPERATING SURPLUS / (DEFICIT):</span>
                <span class="font-mono text-sm {{ $netSurplus >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                    NPR {{ number_format($netSurplus, 2) }}
                </span>
            </div>

            <!-- Signatures Section -->
            <div class="grid grid-cols-3 gap-8 mt-12 pt-8 border-t border-slate-300 text-center text-xs text-slate-600">
                <div>
                    <div class="border-b border-slate-400 w-36 mx-auto mb-1"></div>
                    <p class="font-bold text-slate-800">Prepared By</p>
                    <p class="text-[10px]">Head Accountant</p>
                </div>
                <div>
                    <div class="border-b border-slate-400 w-36 mx-auto mb-1"></div>
                    <p class="font-bold text-slate-800">Audited By</p>
                    <p class="text-[10px]">Internal Auditor</p>
                </div>
                <div>
                    <div class="border-b border-slate-400 w-36 mx-auto mb-1"></div>
                    <p class="font-bold text-slate-800">Approved By</p>
                    <p class="text-[10px]">Managing Director / Head</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
