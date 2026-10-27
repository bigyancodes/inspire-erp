<div class="space-y-6">
    <!-- Quick Actions -->
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('accounts.expenses.create') }}"
            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2.5 rounded-xl text-xs transition shadow-xs flex items-center">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Log Expense Voucher
        </a>

        <a href="{{ route('accounts.index') }}"
            class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-4 py-2.5 rounded-xl text-xs font-semibold transition flex items-center ml-auto shadow-2xs">
            Full Financial Hub &rarr;
        </a>
    </div>

    <!-- Operating Expense KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <!-- Approved Expenses -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Approved Expenses</p>
                <div class="w-8 h-8 rounded-xl bg-rose-50 border border-rose-200 flex items-center justify-center text-rose-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2">NPR {{ number_format($data['total_expenses'], 2) }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Audited company disbursements</p>
        </div>

        <!-- Month Expenses -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Expenses (This Month)</p>
                <div class="w-8 h-8 rounded-xl bg-indigo-50 border border-indigo-200 flex items-center justify-center text-indigo-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-indigo-600 mt-2">NPR {{ number_format($data['month_expenses'], 2) }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Disbursed in {{ now()->format('F Y') }}</p>
        </div>

        <!-- Pending Approval -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Pending Vouchers</p>
                <div class="w-8 h-8 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-amber-600 mt-2">{{ $data['pending_expenses_count'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">NPR {{ number_format($data['pending_expenses_amount'], 2) }} awaiting audit</p>
        </div>
    </div>

    <!-- Main Grid: Pending Expenses & Recent Vouchers -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pending Expense Review -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900 tracking-wide">Pending Expenses Awaiting Review</h3>
                <a href="{{ route('accounts.expenses.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-amber-600 hover:underline">Full Queue ({{ $data['pending_expenses_count'] }}) &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($data['pending_expense_vouchers'] as $expense)
                    <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="font-mono text-xs font-bold text-indigo-600">{{ $expense->expense_number }}</span>
                                <span class="text-[10px] bg-slate-100 text-slate-700 border border-slate-200 px-1.5 py-0.5 rounded font-medium">{{ $expense->category?->name }}</span>
                            </div>
                            <p class="text-xs text-slate-900 font-semibold mt-0.5">{{ $expense->title }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">{{ $expense->expense_date?->format('d M Y') }} • By: {{ $expense->recordedBy?->name }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="font-mono text-xs font-bold text-slate-900">NPR {{ number_format($expense->amount, 2) }}</span>
                            <a href="{{ route('accounts.expenses.show', $expense) }}" class="text-[11px] font-semibold text-indigo-600 hover:underline block mt-1">
                                Review &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No expense vouchers pending review.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Expense Vouchers -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900 tracking-wide">Recent Expense Vouchers</h3>
                <a href="{{ route('accounts.expenses.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">All Expenses &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($data['recent_expenses'] as $exp)
                    <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                        <div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('accounts.expenses.show', $exp) }}" class="font-mono text-xs font-bold text-indigo-600 hover:underline">
                                    {{ $exp->expense_number }}
                                </a>
                                <span class="text-[10px] @if($exp->isApproved()) bg-emerald-50 text-emerald-700 border border-emerald-200 @elseif($exp->isPending()) bg-amber-50 text-amber-700 border border-amber-200 @else bg-rose-50 text-rose-700 border border-rose-200 @endif px-2 py-0.5 rounded uppercase font-mono font-medium">
                                    {{ $exp->approval_status }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-900 font-semibold mt-0.5">{{ $exp->title }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                {{ $exp->category?->name }} • {{ $exp->expense_date?->format('d M Y') }}
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="font-mono text-xs font-bold text-slate-900">NPR {{ number_format($exp->amount, 2) }}</span>
                            <a href="{{ route('accounts.expenses.show', $exp) }}" class="text-[11px] font-semibold text-indigo-600 hover:underline block mt-1">
                                Details &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No recent expenses logged.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
