<x-layouts.app title="Candidate Payment Receipts — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Candidate Payment Receipts</h1>
                <p class="text-xs text-slate-400 mt-0.5">Official serialized receipt vouchers (`RCP-YYYY-XXXX`) issued to candidates for recruitment services, medical, and visa fees.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('accounts.index') }}"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700/80 px-3 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                    &larr; Accounts Hub
                </a>

                <a href="{{ route('accounts.payments.create') }}"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-lg shadow-emerald-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Issue New Receipt
                </a>
            </div>
        </div>

        <!-- Metric Badges -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Valid Collections</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1">NPR {{ number_format($totalCollected, 2) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Confirmed bank &amp; cash intake</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Valid Vouchers Issued</p>
                <p class="text-2xl font-bold text-white mt-1">{{ number_format($validReceiptsCount) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Active fiscal payment vouchers</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Cancelled Vouchers</p>
                <p class="text-2xl font-bold text-rose-400 mt-1">{{ number_format($cancelledReceiptsCount) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Audited voided vouchers</p>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <form method="GET" action="{{ route('accounts.payments.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Search term -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Search</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Receipt #, candidate, ref..."
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                </div>

                <!-- Status filter -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Status</label>
                    <select name="status" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        <option value="">All Statuses</option>
                        <option value="valid" {{ request('status') === 'valid' ? 'selected' : '' }}>Valid</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <!-- Payment Method -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Method</label>
                    <select name="payment_method" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        <option value="">All Methods</option>
                        @foreach(\App\Models\CandidatePayment::PAYMENT_METHODS as $key => $label)
                            <option value="{{ $key }}" {{ request('payment_method') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Payment Type -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Fee Type</label>
                    <select name="payment_type" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        <option value="">All Fee Types</option>
                        @foreach(\App\Models\CandidatePayment::PAYMENT_TYPES as $key => $label)
                            <option value="{{ $key }}" {{ request('payment_type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Actions -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 rounded-xl text-xs transition">
                        Filter
                    </button>
                    <a href="{{ route('accounts.payments.index') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold px-3 py-2 rounded-xl text-xs transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Payments Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/80 text-slate-400 border-b border-slate-800 text-[11px] uppercase tracking-wider font-semibold">
                        <tr>
                            <th class="py-3.5 px-4">Receipt Voucher #</th>
                            <th class="py-3.5 px-4">Candidate</th>
                            <th class="py-3.5 px-4">Fee Classification</th>
                            <th class="py-3.5 px-4">Amount (NPR)</th>
                            <th class="py-3.5 px-4">Method &amp; Ref</th>
                            <th class="py-3.5 px-4">Date &amp; Cashier</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($payments as $payment)
                            <tr class="hover:bg-slate-800/30 transition {{ $payment->isCancelled() ? 'opacity-60 bg-red-950/10' : '' }}">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <a href="{{ route('accounts.payments.receipt', $payment) }}" class="font-mono font-bold text-emerald-400 hover:underline">
                                        {{ $payment->payment_number }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-medium text-white">{{ $payment->candidate?->full_name }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono">
                                        {{ $payment->candidate?->candidate_code }} • Passport: {{ $payment->candidate?->passport_number }}
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-block bg-slate-800 px-2 py-0.5 rounded text-[11px] text-slate-300 font-medium">
                                        {{ \App\Models\CandidatePayment::PAYMENT_TYPES[$payment->payment_type] ?? $payment->payment_type }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-sm {{ $payment->isValid() ? 'text-white' : 'text-slate-500 line-through' }}">
                                        {{ number_format($payment->amount, 2) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="text-slate-200">{{ \App\Models\CandidatePayment::PAYMENT_METHODS[$payment->payment_method] ?? $payment->payment_method }}</div>
                                    @if($payment->reference_number)
                                        <div class="text-[10px] text-slate-400 font-mono">Ref: {{ $payment->reference_number }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="text-white">{{ $payment->receipt_date?->format('d M Y') }}</div>
                                    <div class="text-[11px] text-slate-400">By: {{ $payment->receivedBy?->name }}</div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if($payment->isValid())
                                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2 py-0.5 rounded text-[10px] font-mono uppercase font-semibold">
                                            Valid
                                        </span>
                                    @else
                                        <span class="bg-red-500/10 text-red-400 border border-red-500/20 px-2 py-0.5 rounded text-[10px] font-mono uppercase font-semibold">
                                            Cancelled
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('accounts.payments.receipt', $payment) }}"
                                            class="bg-slate-800 hover:bg-slate-700 text-slate-200 px-2.5 py-1 rounded-lg text-xs font-semibold transition"
                                            title="View &amp; Print Receipt Voucher">
                                            Voucher
                                        </a>

                                        @if($payment->candidate)
                                            <a href="{{ route('candidates.ledger.show', $payment->candidate) }}"
                                                class="bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white px-2.5 py-1 rounded-lg text-xs font-semibold transition"
                                                title="View Candidate Ledger">
                                                Ledger
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-10 text-slate-500">
                                    No payment receipts matching your filters were found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($payments->hasPages())
                <div class="p-4 border-t border-slate-800/80">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
