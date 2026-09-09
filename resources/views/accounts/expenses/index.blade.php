<x-layouts.app title="Expenses &amp; Vouchers — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Expenses &amp; Vouchers</h1>
                <p class="text-xs text-slate-400 mt-0.5">Corporate agency overheads, candidate direct processing costs, vendor invoices, and management approvals.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('accounts.index') }}"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700/80 px-3 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                    &larr; Accounts Hub
                </a>

                <a href="{{ route('accounts.expenses.create') }}"
                    class="bg-indigo-600 hover:bg-indigo-500 text-white px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-lg shadow-indigo-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Log New Expense
                </a>
            </div>
        </div>

        <!-- Metric Badges -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Approved Expenses</p>
                <p class="text-2xl font-bold text-white mt-1">NPR {{ number_format($totalApproved, 2) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Audited and sanctioned disbursements</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Pending Audit Review</p>
                <p class="text-2xl font-bold text-amber-400 mt-1">{{ $pendingCount }} vouchers</p>
                <p class="text-[11px] text-amber-300/80 mt-1">Total: NPR {{ number_format($pendingTotal, 2) }}</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Category Portfolios</p>
                <p class="text-2xl font-bold text-indigo-400 mt-1">{{ $categories->count() }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Active ledger classification heads</p>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <form method="GET" action="{{ route('accounts.expenses.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Search term -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Search</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Voucher #, title, payee..."
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                </div>

                <!-- Approval Status -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Approval Status</label>
                    <select name="status" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        <option value="">All Statuses</option>
                        @foreach(\App\Models\Expense::APPROVAL_STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Category filter -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Category</label>
                    <select name="category_id" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Date range -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                </div>

                <!-- Actions -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 rounded-xl text-xs transition">
                        Filter
                    </button>
                    <a href="{{ route('accounts.expenses.index') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold px-3 py-2 rounded-xl text-xs transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Expenses Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/80 text-slate-400 border-b border-slate-800 text-[11px] uppercase tracking-wider font-semibold">
                        <tr>
                            <th class="py-3.5 px-4">Voucher #</th>
                            <th class="py-3.5 px-4">Title &amp; Category</th>
                            <th class="py-3.5 px-4">Linked Entity</th>
                            <th class="py-3.5 px-4">Amount (NPR)</th>
                            <th class="py-3.5 px-4">Payee &amp; Date</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($expenses as $expense)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <a href="{{ route('accounts.expenses.show', $expense) }}" class="font-mono font-bold text-indigo-400 hover:underline">
                                        {{ $expense->expense_number }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-medium text-white">{{ $expense->title }}</div>
                                    <div class="text-[11px] text-slate-400">
                                        {{ $expense->category?->name ?? 'Uncategorized' }}
                                        @if($expense->bill_attachment)
                                            • <span class="text-teal-400">📎 Bill Attached</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($expense->candidate)
                                        <div class="text-white font-medium">{{ $expense->candidate->full_name }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">{{ $expense->candidate->candidate_code }}</div>
                                    @elseif($expense->demand)
                                        <div class="text-white">{{ $expense->demand->company?->name }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">Lot: {{ $expense->demand->lot_number }}</div>
                                    @else
                                        <span class="text-slate-500 italic">Agency Overhead</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-sm text-white">
                                        {{ number_format($expense->amount, 2) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="text-slate-200">{{ $expense->payee_name ?: '—' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $expense->expense_date?->format('d M Y') }}</div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if($expense->isApproved())
                                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2 py-0.5 rounded text-[10px] font-mono uppercase font-semibold">
                                            Approved
                                        </span>
                                    @elseif($expense->isPending())
                                        <span class="bg-amber-500/10 text-amber-400 border border-amber-500/20 px-2 py-0.5 rounded text-[10px] font-mono uppercase font-semibold">
                                            Pending Review
                                        </span>
                                    @else
                                        <span class="bg-rose-500/10 text-rose-400 border border-rose-500/20 px-2 py-0.5 rounded text-[10px] font-mono uppercase font-semibold">
                                            Rejected
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('accounts.expenses.show', $expense) }}"
                                            class="bg-slate-800 hover:bg-slate-700 text-slate-200 px-2.5 py-1 rounded-lg text-xs font-semibold transition">
                                            Details &rarr;
                                        </a>

                                        @if($expense->isPending() && auth()->user()->hasRole(['head', 'superuser']))
                                            <form action="{{ route('accounts.expenses.approve', $expense) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="bg-emerald-600/20 hover:bg-emerald-600 text-emerald-300 hover:text-white border border-emerald-500/30 px-2.5 py-1 rounded-lg text-xs font-semibold transition">
                                                    Approve
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-10 text-slate-500">
                                    No expense vouchers found matching criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($expenses->hasPages())
                <div class="p-4 border-t border-slate-800/80">
                    {{ $expenses->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
