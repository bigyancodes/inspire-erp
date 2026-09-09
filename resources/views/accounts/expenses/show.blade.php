<x-layouts.app title="Expense Voucher {{ $expense->expense_number }} — Inspire ERP">
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2">
                    <span class="font-mono text-xs font-bold text-indigo-400 bg-indigo-500/10 border border-indigo-500/20 px-2 py-0.5 rounded">
                        {{ $expense->expense_number }}
                    </span>
                    <span class="text-xs text-slate-400">• {{ $expense->category?->name ?? 'General' }}</span>
                </div>
                <h1 class="text-xl font-bold text-white tracking-tight mt-1">{{ $expense->title }}</h1>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('accounts.expenses.index') }}"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700/80 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                    &larr; Expenses List
                </a>

                @if($expense->isPending() && auth()->user()->hasRole(['head', 'superuser']))
                    <!-- Approve Button -->
                    <form action="{{ route('accounts.expenses.approve', $expense) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-4 py-1.5 rounded-xl text-xs transition shadow-lg shadow-emerald-600/20 flex items-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Approve Voucher
                        </button>
                    </form>

                    <!-- Reject Button Trigger -->
                    <button type="button" onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                        class="bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 border border-rose-500/30 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                        Reject
                    </button>
                @endif
            </div>
        </div>

        <!-- Rejection Alert if Rejected -->
        @if($expense->isRejected())
            <div class="bg-rose-500/10 border border-rose-500/30 rounded-2xl p-4 text-rose-300 text-xs shadow-lg shadow-rose-500/5">
                <div class="flex items-center space-x-2 font-bold uppercase tracking-wider text-rose-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>VOUCHER REJECTED BY AUDIT</span>
                </div>
                <p class="mt-1">Reviewed and rejected by {{ $expense->approvedBy?->name ?? 'Auditor' }} on {{ $expense->approved_at?->format('d M Y, h:i A') }}.</p>
                <p class="mt-0.5 text-rose-200"><strong>Audit Reason:</strong> {{ $expense->rejection_reason }}</p>
            </div>
        @endif

        <!-- Details Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 Cols: Main Voucher Details -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-sm space-y-5">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                        <div>
                            <span class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider block">Voucher Amount</span>
                            <span class="text-3xl font-black text-white font-mono">NPR {{ number_format($expense->amount, 2) }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider block">Status</span>
                            @if($expense->isApproved())
                                <span class="inline-block bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2.5 py-1 rounded-lg text-xs font-mono font-bold uppercase mt-1">
                                    Approved
                                </span>
                            @elseif($expense->isPending())
                                <span class="inline-block bg-amber-500/10 text-amber-400 border border-amber-500/20 px-2.5 py-1 rounded-lg text-xs font-mono font-bold uppercase mt-1">
                                    Pending Review
                                </span>
                            @else
                                <span class="inline-block bg-rose-500/10 text-rose-400 border border-rose-500/20 px-2.5 py-1 rounded-lg text-xs font-mono font-bold uppercase mt-1">
                                    Rejected
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-slate-400 block text-[11px]">Expense Date:</span>
                            <span class="font-medium text-white">{{ $expense->expense_date?->format('d M Y') }}</span>
                        </div>

                        <div>
                            <span class="text-slate-400 block text-[11px]">Payment Mode:</span>
                            <span class="font-medium text-white">{{ \App\Models\Expense::PAYMENT_METHODS[$expense->payment_method] ?? $expense->payment_method }}</span>
                        </div>

                        <div>
                            <span class="text-slate-400 block text-[11px]">Payee / Beneficiary:</span>
                            <span class="font-medium text-white">{{ $expense->payee_name ?: '—' }}</span>
                        </div>

                        <div>
                            <span class="text-slate-400 block text-[11px]">Bill / Invoice Ref #:</span>
                            <span class="font-mono text-white">{{ $expense->reference_no ?: '—' }}</span>
                        </div>
                    </div>

                    @if($expense->notes)
                        <div class="pt-4 border-t border-slate-800 text-xs">
                            <span class="text-slate-400 block text-[11px] font-semibold mb-1">Notes &amp; Justification:</span>
                            <p class="text-slate-200 bg-slate-950 p-3 rounded-xl border border-slate-800/80 leading-relaxed">{{ $expense->notes }}</p>
                        </div>
                    @endif

                    <!-- Bill Attachment Section -->
                    <div class="pt-4 border-t border-slate-800">
                        <span class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider block mb-2">Supporting Bill / Invoice Slip</span>
                        @if($expense->bill_attachment)
                            <div class="flex items-center justify-between bg-slate-950 p-3 rounded-xl border border-slate-800/80">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-white">Attached Bill Document</p>
                                        <p class="text-[10px] text-slate-400 font-mono">{{ basename($expense->bill_attachment) }}</p>
                                    </div>
                                </div>
                                <a href="{{ asset('storage/' . $expense->bill_attachment) }}" target="_blank"
                                    class="bg-slate-800 hover:bg-slate-700 text-indigo-300 px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                    View Slip &rarr;
                                </a>
                            </div>
                        @else
                            <p class="text-xs text-slate-500 italic">No document or bill attachment uploaded for this expense voucher.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right 1 Col: Entity Linkage & Audit History -->
            <div class="space-y-6">
                <!-- Linked Entity Card -->
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm space-y-4">
                    <h3 class="text-xs font-bold text-white uppercase tracking-wider">Linked Entity</h3>

                    @if($expense->candidate)
                        <div class="bg-slate-950 p-3 rounded-xl border border-slate-800/80 space-y-1 text-xs">
                            <span class="text-[10px] uppercase font-bold text-indigo-400">Candidate Direct Cost</span>
                            <p class="font-bold text-white">{{ $expense->candidate->full_name }}</p>
                            <p class="text-slate-400 font-mono">{{ $expense->candidate->candidate_code }}</p>
                            <a href="{{ route('candidates.ledger.show', $expense->candidate) }}" class="text-[11px] text-indigo-400 hover:underline block pt-2">
                                Candidate Statement &rarr;
                            </a>
                        </div>
                    @elseif($expense->demand)
                        <div class="bg-slate-950 p-3 rounded-xl border border-slate-800/80 space-y-1 text-xs">
                            <span class="text-[10px] uppercase font-bold text-amber-400">Demand / Lot Expense</span>
                            <p class="font-bold text-white">{{ $expense->demand->company?->name }}</p>
                            <p class="text-slate-400 font-mono">Lot #{{ $expense->demand->lot_number }}</p>
                        </div>
                    @else
                        <div class="bg-slate-950 p-3 rounded-xl border border-slate-800/80 text-xs text-slate-400">
                            General Agency Overhead / Corporate Operation Cost
                        </div>
                    @endif
                </div>

                <!-- Audit Trail Card -->
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm space-y-4 text-xs">
                    <h3 class="text-xs font-bold text-white uppercase tracking-wider">Audit Trail</h3>

                    <div class="space-y-3">
                        <div class="flex items-start space-x-2.5">
                            <div class="w-6 h-6 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 shrink-0 text-[10px] font-bold">1</div>
                            <div>
                                <p class="text-white font-medium">Logged &amp; Submitted</p>
                                <p class="text-[11px] text-slate-400">By: {{ $expense->recordedBy?->name }}</p>
                                <p class="text-[10px] text-slate-500 font-mono">{{ $expense->created_at?->format('d M Y, h:i A') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-2.5">
                            <div class="w-6 h-6 rounded-full {{ $expense->isApproved() ? 'bg-emerald-500/20 text-emerald-400' : ($expense->isRejected() ? 'bg-rose-500/20 text-rose-400' : 'bg-slate-800 text-slate-500') }} flex items-center justify-center shrink-0 text-[10px] font-bold">2</div>
                            <div>
                                <p class="text-white font-medium">Audit Verification</p>
                                @if($expense->approvedBy)
                                    <p class="text-[11px] text-slate-400">{{ $expense->approval_status === 'approved' ? 'Approved' : 'Rejected' }} by {{ $expense->approvedBy->name }}</p>
                                    <p class="text-[10px] text-slate-500 font-mono">{{ $expense->approved_at?->format('d M Y, h:i A') }}</p>
                                @else
                                    <p class="text-[11px] text-amber-400 font-mono">Awaiting Management Action</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejection Modal (Hidden by default) -->
    <div id="rejectModal" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4 hidden">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl">
            <div class="flex items-center space-x-2 text-rose-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <h3 class="text-base font-bold text-white">Reject Expense Voucher</h3>
            </div>
            <p class="text-xs text-slate-300">
                Please provide an audit rejection reason for voucher <strong class="font-mono text-white">{{ $expense->expense_number }}</strong>.
            </p>

            <form action="{{ route('accounts.expenses.reject', $expense) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Rejection Reason <span class="text-rose-400">*</span></label>
                    <textarea name="rejection_reason" rows="3" required placeholder="e.g. Missing official VAT invoice, excessive amount without quotation..."
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-rose-500"></textarea>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2">
                    <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')"
                        class="px-3 py-1.5 text-xs text-slate-400 hover:text-white transition">
                        Back
                    </button>
                    <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white font-semibold px-4 py-1.5 rounded-xl text-xs transition">
                        Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
