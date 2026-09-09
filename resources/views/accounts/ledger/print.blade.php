<x-layouts.app title="Statement of Account — {{ $candidate->full_name }}">
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Top Action Bar (Hidden on Print) -->
        <div class="flex items-center justify-between print:hidden">
            <a href="{{ route('candidates.ledger.show', $candidate) }}" class="text-xs text-slate-400 hover:text-white flex items-center transition">
                &larr; Back to Candidate Ledger
            </a>

            <button type="button" onclick="window.print()"
                class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-1.5 rounded-xl text-xs font-semibold transition flex items-center shadow-lg shadow-indigo-600/20">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Print Statement of Account
            </button>
        </div>

        <!-- Printable Document -->
        <div id="printableStatement" class="bg-white text-slate-900 rounded-2xl p-8 shadow-2xl border border-slate-200 print:shadow-none print:border-none print:p-2 print:m-0 print:rounded-none">
            <!-- Header -->
            <div class="flex items-start justify-between border-b-2 border-slate-800 pb-5">
                <div>
                    <h2 class="text-xl font-black tracking-tight text-slate-950 uppercase">INSPIRE OVERSEAS RECRUITMENT</h2>
                    <p class="text-[11px] text-slate-600 font-medium">Govt. Lic. No: 1284/074/075 • Kathmandu, Nepal</p>
                    <p class="text-[11px] text-slate-600">Phone: +977-1-4422000 • Email: accounts@inspireoverseas.com</p>
                </div>
                <div class="text-right">
                    <div class="inline-block bg-slate-950 text-white px-3 py-1 text-xs font-black tracking-widest uppercase rounded">
                        STATEMENT OF ACCOUNT
                    </div>
                    <p class="text-[11px] text-slate-600 mt-1.5">Statement Date: <strong class="text-slate-900">{{ now()->format('d M Y') }}</strong></p>
                    <p class="font-mono text-xs text-slate-700">Account Ref: <strong>{{ $candidate->candidate_code }}</strong></p>
                </div>
            </div>

            <!-- Candidate Details -->
            <div class="grid grid-cols-2 gap-4 py-4 border-b border-slate-200 text-xs">
                <div class="space-y-1">
                    <p class="text-[11px] text-slate-500 uppercase tracking-wider font-semibold">Candidate Information:</p>
                    <p class="text-sm font-bold text-slate-950">{{ $candidate->full_name }}</p>
                    <p class="text-slate-700 font-mono">Passport No: <strong>{{ $candidate->passport_number }}</strong></p>
                    <p class="text-slate-700">Phone: {{ $candidate->phone }}</p>
                    <p class="text-slate-700">Address: {{ $candidate->district }}, {{ $candidate->province }}</p>
                </div>

                <div class="space-y-1 text-right">
                    <p class="text-[11px] text-slate-500 uppercase tracking-wider font-semibold">Assignment Particulars:</p>
                    <p class="text-slate-900 font-semibold">{{ $candidate->demand?->company?->name ?? 'Unassigned' }}</p>
                    <p class="text-slate-700">Lot: <strong>{{ $candidate->demand?->lot_number ?? 'N/A' }}</strong></p>
                    <p class="text-slate-700">Trade: <strong>{{ $candidate->demandJob?->job_title ?? 'General' }}</strong></p>
                    @if($candidate->pro)
                        <p class="text-slate-600">PRO: {{ $candidate->pro->name }}</p>
                    @endif
                </div>
            </div>

            <!-- Financial Position Highlights -->
            <div class="grid grid-cols-4 gap-3 my-4 bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs text-center">
                <div class="bg-white p-2 rounded border border-slate-200">
                    <span class="text-[10px] text-slate-500 block uppercase font-semibold">Agreed Package</span>
                    <strong class="font-mono text-slate-950 text-sm">NPR {{ number_format($summary['agreed_amount'], 2) }}</strong>
                </div>
                <div class="bg-white p-2 rounded border border-slate-200">
                    <span class="text-[10px] text-slate-500 block uppercase font-semibold">Discount</span>
                    <strong class="font-mono text-teal-700 text-sm">NPR {{ number_format($summary['discount_amount'], 2) }}</strong>
                </div>
                <div class="bg-white p-2 rounded border border-slate-200">
                    <span class="text-[10px] text-slate-500 block uppercase font-semibold">Total Paid</span>
                    <strong class="font-mono text-emerald-700 text-sm">NPR {{ number_format($summary['total_paid'], 2) }}</strong>
                </div>
                <div class="bg-white p-2 rounded border border-slate-200">
                    <span class="text-[10px] text-slate-500 block uppercase font-semibold">Balance Remaining</span>
                    <strong class="font-mono text-amber-700 text-sm">NPR {{ number_format($summary['balance_due'], 2) }}</strong>
                </div>
            </div>

            <!-- Ledger Table -->
            <div class="py-2">
                <table class="w-full text-xs text-left">
                    <thead>
                        <tr class="border-b-2 border-slate-300 text-slate-600 uppercase text-[10px] tracking-wider font-bold">
                            <th class="py-2">Date</th>
                            <th class="py-2">Particulars / Transaction</th>
                            <th class="py-2">Voucher / Ref #</th>
                            <th class="py-2 text-right">Debit (NPR)</th>
                            <th class="py-2 text-right">Credit (NPR)</th>
                            <th class="py-2 text-right">Balance (NPR)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($ledger as $row)
                            <tr>
                                <td class="py-2 text-slate-600 font-mono">{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                                <td class="py-2 font-medium text-slate-900">
                                    {{ $row['title'] }}
                                    @if(!empty($row['notes']))
                                        <div class="text-[10px] text-slate-500">{{ $row['notes'] }}</div>
                                    @endif
                                </td>
                                <td class="py-2 font-mono text-slate-700">{{ $row['reference'] }}</td>
                                <td class="py-2 text-right font-mono">{{ $row['debit'] > 0 ? number_format($row['debit'], 2) : '—' }}</td>
                                <td class="py-2 text-right font-mono text-emerald-700">{{ $row['credit'] > 0 ? number_format($row['credit'], 2) : '—' }}</td>
                                <td class="py-2 text-right font-mono font-bold text-slate-950">{{ number_format($row['running_balance'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-slate-800 font-bold">
                            <td colspan="5" class="py-3 text-right text-slate-900 uppercase">Outstanding Balance Due:</td>
                            <td class="py-3 text-right font-mono font-black text-sm text-slate-950">
                                NPR {{ number_format($summary['balance_due'], 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Signatures -->
            <div class="grid grid-cols-2 gap-8 pt-10 mt-6 border-t border-slate-200 text-xs">
                <div class="text-center pt-8 border-t border-dashed border-slate-400">
                    <p class="font-bold text-slate-900">{{ $candidate->full_name }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Candidate / Depositor Signature</p>
                </div>

                <div class="text-center pt-8 border-t border-dashed border-slate-400">
                    <p class="font-bold text-slate-900">Authorized Accounts Signatory</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Inspire Overseas Recruitment Services</p>
                </div>
            </div>

            <!-- Footer note -->
            <div class="mt-8 pt-4 border-t border-slate-200 text-[10px] text-center text-slate-500">
                Official statement generated on {{ now()->format('d M Y, h:i A') }} • Any discrepancy must be notified within 7 days of statement date.
            </div>
        </div>
    </div>

    <!-- Print Styles -->
    <style>
        @media print {
            body {
                background: white !important;
                color: black !important;
            }
            aside, nav, header, .print\:hidden {
                display: none !important;
            }
            #printableStatement {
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
