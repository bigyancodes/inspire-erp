<x-layouts.app title="Receipt Voucher {{ $payment->payment_number }} — Inspire ERP">
    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Top Action Bar (Hidden on Print) -->
        <div class="flex items-center justify-between print:hidden">
            <a href="{{ route('accounts.payments.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center transition">
                &larr; Back to Payment Receipts
            </a>

            <div class="flex items-center space-x-2.5">
                @if($payment->isValid())
                    @if(auth()->user()->hasRole(['account', 'head', 'superuser']))
                        <!-- Cancel Voucher Trigger -->
                        <button type="button" onclick="document.getElementById('cancelModal').classList.remove('hidden')"
                            class="bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 border border-rose-500/30 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                            Cancel / Void Voucher
                        </button>
                    @endif
                @endif

                @if($payment->candidate)
                    <a href="{{ route('candidates.ledger.show', $payment->candidate) }}"
                        class="bg-indigo-600/20 hover:bg-indigo-600/30 text-indigo-300 border border-indigo-500/30 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                        Candidate Ledger
                    </a>
                @endif

                <button type="button" onclick="window.print()"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-1.5 rounded-xl text-xs font-semibold transition flex items-center shadow-lg shadow-emerald-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Print Receipt Voucher
                </button>
            </div>
        </div>

        @if($payment->isCancelled())
            <!-- Cancelled Notice -->
            <div class="bg-rose-500/10 border border-rose-500/30 rounded-2xl p-4 text-rose-300 text-xs shadow-lg shadow-rose-500/5 print:border-red-600">
                <div class="flex items-center space-x-2 font-bold uppercase tracking-wider text-rose-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>VOICE / CANCELLED VOUCHER</span>
                </div>
                <p class="mt-1">This voucher was cancelled on {{ $payment->cancelled_at?->format('d M Y, h:i A') }} by {{ $payment->cancelledBy?->name }}.</p>
                <p class="mt-0.5 text-rose-200"><strong>Reason:</strong> {{ $payment->cancellation_reason }}</p>
            </div>
        @endif

        <!-- Printable Voucher Slip -->
        <div id="printableVoucher" class="bg-white text-slate-900 rounded-2xl p-8 shadow-2xl border border-slate-200 print:shadow-none print:border-none print:p-2 print:m-0 print:rounded-none">
            <!-- Header -->
            <div class="flex items-start justify-between border-b-2 border-slate-800 pb-5">
                <div>
                    <h2 class="text-xl font-black tracking-tight text-slate-950 uppercase">INSPIRE OVERSEAS RECRUITMENT</h2>
                    <p class="text-[11px] text-slate-600 font-medium">Govt. Lic. No: 1284/074/075 • Kathmandu, Nepal</p>
                    <p class="text-[11px] text-slate-600">Phone: +977-1-4422000 • Email: info@inspireoverseas.com</p>
                </div>
                <div class="text-right">
                    <div class="inline-block bg-slate-950 text-white px-3 py-1 text-xs font-black tracking-widest uppercase rounded">
                        OFFICIAL RECEIPT
                    </div>
                    <p class="font-mono text-sm font-bold text-slate-950 mt-1.5">{{ $payment->payment_number }}</p>
                    <p class="text-[11px] text-slate-600 mt-0.5">Date: <strong class="text-slate-900">{{ $payment->receipt_date?->format('d M Y') }}</strong></p>
                </div>
            </div>

            <!-- Candidate Details Grid -->
            <div class="grid grid-cols-2 gap-4 py-4 border-b border-slate-200 text-xs">
                <div class="space-y-1">
                    <p class="text-[11px] text-slate-500 uppercase tracking-wider font-semibold">Received From:</p>
                    <p class="text-sm font-bold text-slate-950">{{ $payment->candidate?->full_name }}</p>
                    <p class="text-slate-700 font-mono">Candidate Code: <strong>{{ $payment->candidate?->candidate_code }}</strong></p>
                    <p class="text-slate-700 font-mono">Passport No: <strong>{{ $payment->candidate?->passport_number }}</strong></p>
                    <p class="text-slate-700">Phone: {{ $payment->candidate?->phone }}</p>
                </div>

                <div class="space-y-1 text-right">
                    <p class="text-[11px] text-slate-500 uppercase tracking-wider font-semibold">Employment Assignment:</p>
                    <p class="text-slate-900 font-semibold">{{ $payment->candidate?->demand?->company?->name ?? 'Unassigned' }}</p>
                    <p class="text-slate-700">Trade: <strong>{{ $payment->candidate?->demandJob?->job_title ?? 'General' }}</strong></p>
                    @if($payment->candidate?->pro)
                        <p class="text-slate-600">PRO: {{ $payment->candidate->pro->name }}</p>
                    @endif
                    <p class="text-slate-600">Payment Status: <strong class="uppercase {{ $payment->isValid() ? 'text-emerald-700' : 'text-rose-600' }}">{{ $payment->status }}</strong></p>
                </div>
            </div>

            <!-- Payment Line Item -->
            <div class="py-4">
                <table class="w-full text-xs text-left">
                    <thead>
                        <tr class="border-b-2 border-slate-300 text-slate-600 uppercase text-[10px] tracking-wider font-bold">
                            <th class="py-2">Description / Particulars</th>
                            <th class="py-2">Payment Method</th>
                            <th class="py-2">Txn / Cheque Ref</th>
                            <th class="py-2 text-right">Amount (NPR)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <tr>
                            <td class="py-3 font-semibold text-slate-900">
                                {{ \App\Models\CandidatePayment::PAYMENT_TYPES[$payment->payment_type] ?? $payment->payment_type }}
                                @if($payment->remarks)
                                    <div class="text-[11px] font-normal text-slate-600 mt-0.5">{{ $payment->remarks }}</div>
                                @endif
                            </td>
                            <td class="py-3 text-slate-800">
                                {{ \App\Models\CandidatePayment::PAYMENT_METHODS[$payment->payment_method] ?? $payment->payment_method }}
                            </td>
                            <td class="py-3 font-mono text-slate-700">
                                {{ $payment->reference_number ?: '—' }}
                            </td>
                            <td class="py-3 text-right font-mono font-bold text-sm text-slate-950">
                                {{ number_format($payment->amount, 2) }}
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-slate-800">
                            <th colspan="3" class="py-2.5 text-right font-bold text-slate-900 uppercase text-xs">Total Received:</th>
                            <th class="py-2.5 text-right font-mono font-black text-base text-slate-950">
                                NPR {{ number_format($payment->amount, 2) }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Ledger Position Summary (For candidate's financial awareness) -->
            @if($payment->candidate)
                @php $fs = $payment->candidate->getFinancialSummary(); @endphp
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 my-4 text-xs">
                    <p class="text-[10px] uppercase font-bold text-slate-500 tracking-wider mb-1.5">Running Statement Position</p>
                    <div class="grid grid-cols-3 gap-2 text-center">
                        <div class="bg-white p-2 rounded border border-slate-200">
                            <span class="text-[10px] text-slate-500 block">Agreed Package (Net)</span>
                            <strong class="font-mono text-slate-900">NPR {{ number_format($fs['net_payable'], 2) }}</strong>
                        </div>
                        <div class="bg-white p-2 rounded border border-slate-200">
                            <span class="text-[10px] text-slate-500 block">Total Paid To Date</span>
                            <strong class="font-mono text-emerald-700">NPR {{ number_format($fs['total_paid'], 2) }}</strong>
                        </div>
                        <div class="bg-white p-2 rounded border border-slate-200">
                            <span class="text-[10px] text-slate-500 block">Balance Remaining</span>
                            <strong class="font-mono text-amber-700">NPR {{ number_format($fs['balance_due'], 2) }}</strong>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Signatures -->
            <div class="grid grid-cols-2 gap-8 pt-10 mt-6 border-t border-slate-200 text-xs">
                <div class="text-center pt-8 border-t border-dashed border-slate-400">
                    <p class="font-bold text-slate-900">Candidate / Depositor Signature</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">I confirm payment of the stated amount.</p>
                </div>

                <div class="text-center pt-8 border-t border-dashed border-slate-400">
                    <p class="font-bold text-slate-900">{{ $payment->receivedBy?->name ?? 'Accounts Officer' }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Authorized Cashier / Finance Officer</p>
                </div>
            </div>

            <!-- Footer note -->
            <div class="mt-8 pt-4 border-t border-slate-200 text-[10px] text-center text-slate-500">
                This is a computer-generated receipt voucher issued by Inspire ERP. Official receipts are valid only upon full bank realization for cheques.
            </div>
        </div>
    </div>

    <!-- Cancellation Modal (Hidden by default) -->
    <div id="cancelModal" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4 hidden">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl">
            <div class="flex items-center space-x-2 text-rose-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <h3 class="text-base font-bold text-white">Void / Cancel Receipt Voucher</h3>
            </div>
            <p class="text-xs text-slate-300">
                Are you sure you want to cancel voucher <strong class="font-mono text-white">{{ $payment->payment_number }}</strong>? This action will reverse the candidate payment in the financial ledger and cannot be undone.
            </p>

            <form action="{{ route('accounts.payments.cancel', $payment) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Reason for Cancellation <span class="text-rose-400">*</span></label>
                    <textarea name="cancellation_reason" rows="3" required placeholder="e.g. Duplicate entry, bounced cheque, cashier typo..."
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-rose-500"></textarea>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2">
                    <button type="button" onclick="document.getElementById('cancelModal').classList.add('hidden')"
                        class="px-3 py-1.5 text-xs text-slate-400 hover:text-white transition">
                        Back
                    </button>
                    <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white font-semibold px-4 py-1.5 rounded-xl text-xs transition">
                        Confirm Cancellation
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Print Specific Styles -->
    <style>
        @media print {
            body {
                background: white !important;
                color: black !important;
            }
            aside, nav, header, .print\:hidden {
                display: none !important;
            }
            #printableVoucher {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                margin: 0 !important;
                padding: 15px !important;
                width: 100% !important;
                max-width: 100% !important;
            }
        }
    </style>
</x-layouts.app>
