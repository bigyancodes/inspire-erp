<x-layouts.app title="Candidate Statement of Account — {{ $candidate->full_name }}">
    <div class="max-w-6xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2">
                    <span class="font-mono text-xs font-bold text-indigo-400 bg-indigo-500/10 border border-indigo-500/20 px-2 py-0.5 rounded">
                        {{ $candidate->candidate_code }}
                    </span>
                    <span class="text-xs text-slate-400">• Financial Running Ledger</span>
                </div>
                <h1 class="text-xl font-bold text-white tracking-tight mt-1">{{ $candidate->full_name }}</h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    Passport: <span class="font-mono text-slate-200">{{ $candidate->passport_number }}</span>
                    @if($candidate->demand)
                        • Employer: <span class="text-slate-200">{{ $candidate->demand->company?->name }}</span>
                        • Job Trade: <span class="text-slate-200">{{ $candidate->demandJob?->job_title }}</span>
                    @endif
                    @if($candidate->pro)
                        • PRO: <span class="text-slate-200">{{ $candidate->pro->name }}</span>
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('candidates.show', $candidate) }}"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700/80 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                    &larr; Candidate Dossier
                </a>

                <a href="{{ route('candidates.ledger.print', $candidate) }}" target="_blank"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700/80 px-3 py-1.5 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                    <svg class="w-4 h-4 mr-1.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Print Statement
                </a>

                <a href="{{ route('accounts.payments.create', ['candidate_id' => $candidate->id]) }}"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white px-3.5 py-1.5 rounded-xl text-xs font-semibold transition flex items-center shadow-lg shadow-emerald-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Receive Payment
                </a>
            </div>
        </div>

        <!-- Financial Summary Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <!-- Agreed Package -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-3.5 shadow-sm">
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">Agreed Fee</span>
                <p class="text-base font-bold text-white font-mono mt-1">NPR {{ number_format($summary['agreed_amount'], 2) }}</p>
                <span class="text-[10px] text-slate-500 block mt-0.5">Gross contractual</span>
            </div>

            <!-- Discount -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-3.5 shadow-sm">
                <span class="text-[10px] uppercase font-bold text-teal-400 tracking-wider block">Discount</span>
                <p class="text-base font-bold text-teal-400 font-mono mt-1">- NPR {{ number_format($summary['discount_amount'], 2) }}</p>
                <span class="text-[10px] text-slate-500 block mt-0.5">Approved concession</span>
            </div>

            <!-- Net Payable -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-3.5 shadow-sm">
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">Net Payable</span>
                <p class="text-base font-bold text-indigo-400 font-mono mt-1">NPR {{ number_format($summary['net_payable'], 2) }}</p>
                <span class="text-[10px] text-slate-500 block mt-0.5">Net candidate liability</span>
            </div>

            <!-- Total Paid -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-3.5 shadow-sm">
                <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-wider block">Total Paid</span>
                <p class="text-base font-bold text-emerald-400 font-mono mt-1">NPR {{ number_format($summary['total_paid'], 2) }}</p>
                <span class="text-[10px] text-slate-500 block mt-0.5">{{ $summary['payment_progress'] }}% realized</span>
            </div>

            <!-- Balance Due -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-3.5 shadow-sm">
                <span class="text-[10px] uppercase font-bold text-amber-400 tracking-wider block">Balance Due</span>
                <p class="text-base font-bold text-amber-400 font-mono mt-1">NPR {{ number_format($summary['balance_due'], 2) }}</p>
                <span class="text-[10px] text-slate-500 block mt-0.5">Remaining outstanding</span>
            </div>

            <!-- Direct Expenses -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-3.5 shadow-sm">
                <span class="text-[10px] uppercase font-bold text-rose-400 tracking-wider block">Agency Cost</span>
                <p class="text-base font-bold text-rose-400 font-mono mt-1">NPR {{ number_format($summary['direct_expenses'], 2) }}</p>
                <span class="text-[10px] text-slate-500 block mt-0.5">Direct expense incurred</span>
            </div>
        </div>

        <!-- Payment Realization Progress Bar -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs mb-1.5">
                <div class="flex items-center space-x-2">
                    <span class="font-semibold text-white">Payment Realization Progress</span>
                    @if($summary['is_fully_paid'])
                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2 py-0.5 rounded text-[10px] font-mono uppercase font-bold">
                            Fully Settled
                        </span>
                    @endif
                </div>
                <span class="font-mono text-xs font-bold text-emerald-400">{{ $summary['payment_progress'] }}%</span>
            </div>
            <div class="w-full bg-slate-800 rounded-full h-2.5 overflow-hidden">
                <div class="bg-gradient-to-r from-teal-500 to-emerald-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $summary['payment_progress'] }}%"></div>
            </div>
        </div>

        <!-- Agreed Fee Package Setting Box (Accounts/Management Only) -->
        @if(auth()->user()->hasRole(['account', 'head', 'superuser']))
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-xs font-bold text-white uppercase tracking-wider">Update Contractual Fee Agreement</h3>
                    <span class="text-[11px] text-slate-400">Financial Management Authorized</span>
                </div>
                <form action="{{ route('candidates.ledger.update-fee', $candidate) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Agreed Service Charge (NPR)</label>
                        <input type="number" step="0.01" name="agreed_amount" value="{{ old('agreed_amount', $candidate->agreed_amount) }}" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Discount Concession (NPR)</label>
                        <input type="number" step="0.01" name="discount_amount" value="{{ old('discount_amount', $candidate->discount_amount) }}" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500 font-mono">
                    </div>

                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 rounded-xl text-xs transition shadow-md shadow-indigo-600/20">
                            Save Billing Terms
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <!-- Running Ledger Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-4 border-b border-slate-800/80 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                    <h3 class="text-sm font-bold text-white tracking-wide">Chronological Running Statement of Account</h3>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('accounts.expenses.create', ['candidate_id' => $candidate->id]) }}"
                        class="text-xs text-indigo-400 hover:underline">
                        + Tag Candidate Expense
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/80 text-slate-400 border-b border-slate-800 text-[11px] uppercase tracking-wider font-semibold">
                        <tr>
                            <th class="py-3.5 px-4">Date</th>
                            <th class="py-3.5 px-4">Particulars / Description</th>
                            <th class="py-3.5 px-4">Voucher Ref #</th>
                            <th class="py-3.5 px-4 text-right">Debit (NPR)</th>
                            <th class="py-3.5 px-4 text-right">Credit (NPR)</th>
                            <th class="py-3.5 px-4 text-right">Balance Due (NPR)</th>
                            <th class="py-3.5 px-4">Status / Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($ledger as $item)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-400 font-mono">
                                    {{ \Carbon\Carbon::parse($item['date'])->format('d M Y') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-medium text-white">{{ $item['title'] }}</div>
                                    @if(!empty($item['notes']))
                                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $item['notes'] }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-mono">
                                    @if($item['type'] === 'payment')
                                        <a href="{{ route('accounts.payments.index', ['q' => $item['reference']]) }}" class="text-emerald-400 font-bold hover:underline">
                                            {{ $item['reference'] }}
                                        </a>
                                    @elseif($item['type'] === 'expense')
                                        <a href="{{ route('accounts.expenses.index', ['q' => $item['reference']]) }}" class="text-rose-400 font-bold hover:underline">
                                            {{ $item['reference'] }}
                                        </a>
                                    @else
                                        <span class="text-slate-400">{{ $item['reference'] }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap font-mono">
                                    @if($item['debit'] > 0)
                                        <span class="font-bold text-white">{{ number_format($item['debit'], 2) }}</span>
                                    @else
                                        <span class="text-slate-600">—</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap font-mono">
                                    @if($item['credit'] > 0)
                                        <span class="font-bold text-emerald-400">{{ number_format($item['credit'], 2) }}</span>
                                    @else
                                        <span class="text-slate-600">—</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap font-mono font-bold text-amber-300">
                                    NPR {{ number_format($item['running_balance'], 2) }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono uppercase font-semibold
                                        {{ $item['status'] === 'valid' || $item['status'] === 'approved' || $item['status'] === 'posted' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : ($item['status'] === 'cancelled' || $item['status'] === 'rejected' ? 'bg-rose-500/10 text-rose-400 border border-rose-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/20') }}">
                                        {{ $item['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-10 text-slate-500">
                                    No financial ledger transactions recorded for this candidate yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-950/80 border-t-2 border-slate-800 text-xs font-bold text-white font-mono">
                        <tr>
                            <td colspan="3" class="py-3 px-4 text-right uppercase text-slate-400">Net Balance Due:</td>
                            <td class="py-3 px-4 text-right text-white">NPR {{ number_format($summary['agreed_amount'], 2) }}</td>
                            <td class="py-3 px-4 text-right text-emerald-400">NPR {{ number_format($summary['total_paid'] + $summary['discount_amount'], 2) }}</td>
                            <td class="py-3 px-4 text-right text-amber-400 text-sm">NPR {{ number_format($summary['balance_due'], 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
