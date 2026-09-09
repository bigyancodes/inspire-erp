<div class="space-y-6">
    <!-- Quick Actions -->
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('accounts.payments.create') }}"
            class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-4 py-2.5 rounded-xl text-xs transition shadow-lg shadow-emerald-600/20 flex items-center">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Issue Receipt Voucher
        </a>

        <a href="{{ route('accounts.expenses.create') }}"
            class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-2.5 rounded-xl text-xs transition shadow-lg shadow-indigo-600/20 flex items-center">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Log Expense Voucher
        </a>

        <a href="{{ route('accounts.commissions.create') }}"
            class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700/80 px-4 py-2.5 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
            <svg class="w-4 h-4 mr-1.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            Log PRO Commission
        </a>

        <a href="{{ route('accounts.index') }}"
            class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700/80 px-4 py-2.5 rounded-xl text-xs font-semibold transition flex items-center ml-auto">
            Full Financial Hub &rarr;
        </a>
    </div>

    <!-- Financial KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Revenue -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Gross Collections</p>
                <div class="w-8 h-8 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white mt-2">NPR {{ number_format($data['total_revenue'], 2) }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Total candidate payments realized</p>
        </div>

        <!-- Month Revenue -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Revenue (This Month)</p>
                <div class="w-8 h-8 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-indigo-400 mt-2">NPR {{ number_format($data['month_revenue'], 2) }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Intake for {{ now()->format('F Y') }}</p>
        </div>

        <!-- Approved Expenses -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Approved Expenses</p>
                <div class="w-8 h-8 rounded-xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white mt-2">NPR {{ number_format($data['total_expenses'], 2) }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Audited disbursements</p>
        </div>

        <!-- Outstanding Receivables -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Receivables Due</p>
                <div class="w-8 h-8 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-amber-400 mt-2">NPR {{ number_format($data['receivables_due'], 2) }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Pending candidate balances</p>
        </div>
    </div>

    <!-- Main Grid: Recent Payments & Pending Expenses -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Payments -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-white tracking-wide">Recent Receipt Vouchers</h3>
                <a href="{{ route('accounts.payments.index') }}" class="text-xs text-indigo-400 hover:underline">All Receipts &rarr;</a>
            </div>

            <div class="divide-y divide-slate-800/80">
                @forelse($data['recent_payments'] as $payment)
                    <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                        <div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('accounts.payments.receipt', $payment) }}" class="font-mono text-xs font-bold text-emerald-400 hover:underline">
                                    {{ $payment->payment_number }}
                                </a>
                                <span class="text-[10px] bg-slate-800 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ $payment->candidate?->candidate_code }}</span>
                            </div>
                            <p class="text-xs text-white font-medium mt-0.5">{{ $payment->candidate?->full_name }}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">{{ $payment->receipt_date?->format('d M Y') }} • By: {{ $payment->receivedBy?->name }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="font-mono text-xs font-bold text-white">NPR {{ number_format($payment->amount, 2) }}</span>
                            <a href="{{ route('accounts.payments.receipt', $payment) }}" class="text-[11px] text-slate-400 hover:text-white block mt-1">
                                Voucher &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No payment receipts logged yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Pending Expense Review -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-white tracking-wide">Pending Expenses Awaiting Review</h3>
                <a href="{{ route('accounts.expenses.index', ['status' => 'pending']) }}" class="text-xs text-amber-400 hover:underline">Full Queue ({{ $data['pending_expenses_count'] }}) &rarr;</a>
            </div>

            <div class="divide-y divide-slate-800/80">
                @forelse($data['pending_expense_vouchers'] as $expense)
                    <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="font-mono text-xs font-bold text-indigo-400">{{ $expense->expense_number }}</span>
                                <span class="text-[10px] bg-slate-800 text-slate-300 px-1.5 py-0.5 rounded">{{ $expense->category?->name }}</span>
                            </div>
                            <p class="text-xs text-white font-medium mt-0.5">{{ $expense->title }}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">{{ $expense->expense_date?->format('d M Y') }} • By: {{ $expense->recordedBy?->name }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="font-mono text-xs font-bold text-white">NPR {{ number_format($expense->amount, 2) }}</span>
                            <a href="{{ route('accounts.expenses.show', $expense) }}" class="text-[11px] text-indigo-400 hover:underline block mt-1">
                                Review &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No expense vouchers pending review.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
