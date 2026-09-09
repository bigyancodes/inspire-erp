<x-layouts.app title="Issue Candidate Payment Receipt — Inspire ERP">
    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Issue Payment Receipt Voucher</h1>
                <p class="text-xs text-slate-400 mt-0.5">Record money received from candidate and generate an official receipt voucher.</p>
            </div>
            <a href="{{ route('accounts.payments.index') }}"
                class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700/80 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                &larr; Back to Receipts
            </a>
        </div>

        @if($selectedCandidate)
            <!-- Candidate Billing Snapshot -->
            @php $fs = $selectedCandidate->getFinancialSummary(); @endphp
            <div class="bg-indigo-950/30 border border-indigo-500/30 rounded-2xl p-4 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-3 border-b border-indigo-500/20">
                    <div>
                        <span class="text-[10px] font-mono uppercase bg-indigo-500/20 text-indigo-300 px-2 py-0.5 rounded font-bold">{{ $selectedCandidate->candidate_code }}</span>
                        <h3 class="text-base font-bold text-white mt-1">{{ $selectedCandidate->full_name }}</h3>
                        <p class="text-xs text-slate-400">
                            Passport: <span class="text-slate-200 font-mono">{{ $selectedCandidate->passport_number }}</span>
                            @if($selectedCandidate->demand)
                                • Company: <span class="text-slate-200">{{ $selectedCandidate->demand->company?->name }}</span>
                                • Job: <span class="text-slate-200">{{ $selectedCandidate->demandJob?->job_title }}</span>
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('candidates.ledger.show', $selectedCandidate) }}" class="text-xs text-indigo-400 hover:underline flex items-center">
                        Full Ledger Statement &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-3 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Agreed Package:</span>
                        <span class="font-mono font-bold text-white">NPR {{ number_format($fs['agreed_amount'], 2) }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Discount Given:</span>
                        <span class="font-mono font-bold text-teal-400">NPR {{ number_format($fs['discount_amount'], 2) }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Total Paid So Far:</span>
                        <span class="font-mono font-bold text-emerald-400">NPR {{ number_format($fs['total_paid'], 2) }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Outstanding Due:</span>
                        <span class="font-mono font-bold text-amber-400">NPR {{ number_format($fs['balance_due'], 2) }}</span>
                    </div>
                </div>
            </div>
        @endif

        <!-- Form Card -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-sm">
            <form method="POST" action="{{ route('accounts.payments.store') }}" class="space-y-4">
                @csrf

                <!-- Candidate Selection -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Candidate <span class="text-rose-400">*</span></label>
                    <select name="candidate_id" required
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('candidate_id') border-rose-500 @enderror">
                        <option value="">-- Select Candidate --</option>
                        @foreach($candidates as $candidate)
                            <option value="{{ $candidate->id }}" {{ (old('candidate_id', $selectedCandidate?->id) == $candidate->id) ? 'selected' : '' }}>
                                {{ $candidate->candidate_code }} — {{ $candidate->full_name }} (Passport: {{ $candidate->passport_number }})
                            </option>
                        @endforeach
                    </select>
                    @error('candidate_id') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Amount -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Amount Received (NPR) <span class="text-rose-400">*</span></label>
                        <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" required placeholder="e.g. 50000"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 font-mono @error('amount') border-rose-500 @enderror">
                        @error('amount') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Receipt Date -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Receipt Date <span class="text-rose-400">*</span></label>
                        <input type="date" name="receipt_date" value="{{ old('receipt_date', date('Y-m-d')) }}" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('receipt_date') border-rose-500 @enderror">
                        @error('receipt_date') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Payment Fee Type -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Fee Category <span class="text-rose-400">*</span></label>
                        <select name="payment_type" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('payment_type') border-rose-500 @enderror">
                            @foreach(\App\Models\CandidatePayment::PAYMENT_TYPES as $key => $label)
                                <option value="{{ $key }}" {{ old('payment_type', \App\Models\CandidatePayment::TYPE_SERVICE_CHARGE) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('payment_type') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Payment Method <span class="text-rose-400">*</span></label>
                        <select name="payment_method" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('payment_method') border-rose-500 @enderror">
                            @foreach(\App\Models\CandidatePayment::PAYMENT_METHODS as $key => $label)
                                <option value="{{ $key }}" {{ old('payment_method', \App\Models\CandidatePayment::METHOD_CASH) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('payment_method') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Reference / Transaction / Cheque No -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Bank / Cheque / Transaction Ref # (Optional)</label>
                    <input type="text" name="reference_number" value="{{ old('reference_number') }}" placeholder="e.g. Cheque #7849102 or Bank Txn ID"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 font-mono @error('reference_number') border-rose-500 @enderror">
                    @error('reference_number') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Remarks / Notes -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Remarks / Vouching Notes (Optional)</label>
                    <textarea name="remarks" rows="3" placeholder="Additional details or notes about this payment..."
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('remarks') border-rose-500 @enderror">{{ old('remarks') }}</textarea>
                    @error('remarks') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Submission buttons -->
                <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-800">
                    <a href="{{ route('accounts.payments.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-white transition">
                        Cancel
                    </a>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-5 py-2.5 rounded-xl text-xs transition shadow-lg shadow-emerald-600/20 flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Issue &amp; Generate Voucher
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
