<x-layouts.app title="Record New Expense — Inspire ERP">
    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Record Expense Voucher</h1>
                <p class="text-xs text-slate-400 mt-0.5">Log operational overheads or candidate direct processing expenses for management audit and approval.</p>
            </div>
            <a href="{{ route('accounts.expenses.index') }}"
                class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700/80 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                &larr; Back to Expenses
            </a>
        </div>

        @if($selectedCandidate)
            <div class="bg-indigo-950/30 border border-indigo-500/30 rounded-2xl p-4 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-mono uppercase bg-indigo-500/20 text-indigo-300 px-2 py-0.5 rounded font-bold">Candidate Linked</span>
                    <h3 class="text-sm font-bold text-white mt-1">{{ $selectedCandidate->full_name }} ({{ $selectedCandidate->candidate_code }})</h3>
                    <p class="text-xs text-slate-400">Direct candidate cost will be documented in their financial ledger upon approval.</p>
                </div>
                <a href="{{ route('candidates.ledger.show', $selectedCandidate) }}" class="text-xs text-indigo-400 hover:underline">
                    View Statement &rarr;
                </a>
            </div>
        @endif

        <!-- Form Card -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-sm">
            <form method="POST" action="{{ route('accounts.expenses.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Category -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Expense Category <span class="text-rose-400">*</span></label>
                        <select name="expense_category_id" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('expense_category_id') border-rose-500 @enderror">
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('expense_category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ ucfirst($cat->applicable_to) }})
                                </option>
                            @endforeach
                        </select>
                        @error('expense_category_id') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Title -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Expense Title / Description <span class="text-rose-400">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. GAMCA Medical test or Embassy Visa Fee"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('title') border-rose-500 @enderror">
                        @error('title') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Amount -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Amount (NPR) <span class="text-rose-400">*</span></label>
                        <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" required placeholder="e.g. 15000"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 font-mono @error('amount') border-rose-500 @enderror">
                        @error('amount') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Expense Date -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Expense Date <span class="text-rose-400">*</span></label>
                        <input type="date" name="expense_date" value="{{ old('expense_date', date('Y-m-d')) }}" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('expense_date') border-rose-500 @enderror">
                        @error('expense_date') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Payee / Vendor Name -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Payee / Vendor Name</label>
                        <input type="text" name="payee_name" value="{{ old('payee_name') }}" placeholder="e.g. Star Clinic Diagnostic or Nepal Airlines"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('payee_name') border-rose-500 @enderror">
                        @error('payee_name') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Payment Method <span class="text-rose-400">*</span></label>
                        <select name="payment_method" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('payment_method') border-rose-500 @enderror">
                            @foreach(\App\Models\Expense::PAYMENT_METHODS as $key => $label)
                                <option value="{{ $key }}" {{ old('payment_method', \App\Models\Expense::METHOD_CASH) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('payment_method') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Invoice / Cheque Reference -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Bill / Invoice / Cheque #</label>
                        <input type="text" name="reference_no" value="{{ old('reference_no') }}" placeholder="e.g. INV-98410"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 font-mono @error('reference_no') border-rose-500 @enderror">
                        @error('reference_no') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Bill Attachment Upload -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Upload Bill / Receipt Slip (PDF/Image)</label>
                        <input type="file" name="bill_attachment" accept=".pdf,.jpg,.jpeg,.png,.webp"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-400 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-700 @error('bill_attachment') border-rose-500 @enderror">
                        @error('bill_attachment') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Linkage Section -->
                <div class="pt-3 border-t border-slate-800/80">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-3">Optional Entity Tagging</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Candidate Link -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Candidate (If Candidate Specific)</label>
                            <select name="candidate_id"
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                                <option value="">-- None (Agency Overhead) --</option>
                                @foreach($candidates as $candidate)
                                    <option value="{{ $candidate->id }}" {{ (old('candidate_id', $selectedCandidate?->id) == $candidate->id) ? 'selected' : '' }}>
                                        {{ $candidate->candidate_code }} — {{ $candidate->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Demand Link -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Demand / Lot (If Demand Specific)</label>
                            <select name="demand_id"
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                                <option value="">-- None --</option>
                                @foreach($demands as $demand)
                                    <option value="{{ $demand->id }}" {{ old('demand_id') == $demand->id ? 'selected' : '' }}>
                                        Lot {{ $demand->lot_number }} — {{ $demand->company?->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Notes / Justification -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Auditing Notes / Justification</label>
                    <textarea name="notes" rows="3" placeholder="Reason or context for incurring this expense..."
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('notes') border-rose-500 @enderror">{{ old('notes') }}</textarea>
                    @error('notes') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Submission buttons -->
                <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-800">
                    <a href="{{ route('accounts.expenses.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-white transition">
                        Cancel
                    </a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-5 py-2.5 rounded-xl text-xs transition shadow-lg shadow-indigo-600/20 flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Log Expense Voucher
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
