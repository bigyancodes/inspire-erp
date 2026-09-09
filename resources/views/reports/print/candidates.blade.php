<x-layouts.app title="Print Candidate Lifecycle Report — Inspire ERP">
    <div class="max-w-6xl mx-auto space-y-4">
        <!-- Print Trigger Bar -->
        <div class="flex items-center justify-between print:hidden">
            <a href="{{ route('reports.candidates', request()->query()) }}" class="text-xs text-slate-400 hover:text-white transition">
                &larr; Back to Interactive Report
            </a>
            <button type="button" onclick="window.print()"
                class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-1.5 rounded-xl text-xs transition shadow-lg shadow-indigo-600/20 flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Print / Save PDF
            </button>
        </div>

        <!-- Printable Document Slip -->
        <div id="printableReport" class="bg-white text-slate-900 rounded-2xl p-8 shadow-2xl border border-slate-200 print:shadow-none print:border-none print:p-2 print:m-0 print:rounded-none">
            <!-- Header -->
            <div class="flex items-start justify-between border-b-2 border-slate-900 pb-4 mb-4">
                <div>
                    <h2 class="text-xl font-black tracking-tight text-slate-950 uppercase">INSPIRE OVERSEAS RECRUITMENT SERVICES</h2>
                    <p class="text-[11px] text-slate-600 font-medium">Govt. Lic. No: 1284/074/075 • Kathmandu, Nepal</p>
                    <p class="text-[11px] text-slate-600">Operations &amp; Candidate Lifecycle Management System</p>
                </div>
                <div class="text-right">
                    <div class="inline-block bg-slate-950 text-white px-3 py-1 text-xs font-black tracking-widest uppercase rounded">
                        CANDIDATE LIFECYCLE REPORT
                    </div>
                    <p class="text-[11px] text-slate-600 mt-1">Generated: <strong>{{ now()->format('d M Y, H:i') }}</strong></p>
                    <p class="text-[11px] text-slate-600">Records Count: <strong>{{ $candidates->count() }}</strong></p>
                </div>
            </div>

            <!-- Table -->
            <table class="w-full text-[11px] text-left">
                <thead>
                    <tr class="border-b-2 border-slate-300 text-slate-700 uppercase text-[10px] tracking-wider font-bold">
                        <th class="py-2">Code</th>
                        <th class="py-2">Candidate Name</th>
                        <th class="py-2">Passport</th>
                        <th class="py-2">Employer / Lot</th>
                        <th class="py-2">Trade</th>
                        <th class="py-2">PRO</th>
                        <th class="py-2">Status</th>
                        <th class="py-2 text-right">Agreed (NPR)</th>
                        <th class="py-2 text-right">Paid (NPR)</th>
                        <th class="py-2 text-right">Due (NPR)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @php
                        $totAgreed = 0;
                        $totPaid = 0;
                        $totDue = 0;
                    @endphp
                    @foreach($candidates as $c)
                        @php
                            $agreed = (float) $c->agreed_amount;
                            $paid = $c->totalPaid();
                            $due = $c->balanceDue();
                            $totAgreed += $agreed;
                            $totPaid += $paid;
                            $totDue += $due;
                        @endphp
                        <tr>
                            <td class="py-2 font-mono font-bold">{{ $c->candidate_code }}</td>
                            <td class="py-2 font-semibold">{{ $c->full_name }}</td>
                            <td class="py-2 font-mono">{{ $c->passport_number }}</td>
                            <td class="py-2">{{ $c->demand?->company?->name ? Str::limit($c->demand->company->name, 18) : '—' }}</td>
                            <td class="py-2">{{ $c->demandJob?->job_title ?? 'General' }}</td>
                            <td class="py-2">{{ $c->pro?->name ?? 'Direct' }}</td>
                            <td class="py-2 uppercase font-mono text-[10px]">{{ $c->status }}</td>
                            <td class="py-2 text-right font-mono">{{ number_format($agreed, 2) }}</td>
                            <td class="py-2 text-right font-mono text-emerald-800 font-bold">{{ number_format($paid, 2) }}</td>
                            <td class="py-2 text-right font-mono font-bold">{{ number_format($due, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-900 font-bold text-slate-950">
                        <td colspan="7" class="py-3 text-right uppercase">Report Total Sum:</td>
                        <td class="py-3 text-right font-mono">NPR {{ number_format($totAgreed, 2) }}</td>
                        <td class="py-3 text-right font-mono text-emerald-800">NPR {{ number_format($totPaid, 2) }}</td>
                        <td class="py-3 text-right font-mono">NPR {{ number_format($totDue, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            <!-- Signatures -->
            <div class="grid grid-cols-2 gap-8 pt-12 mt-8 border-t border-slate-200 text-xs">
                <div class="text-center pt-8 border-t border-dashed border-slate-400">
                    <p class="font-bold text-slate-900">Prepared by Operations / Documentation</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Inspire ERP Certified Record</p>
                </div>

                <div class="text-center pt-8 border-t border-dashed border-slate-400">
                    <p class="font-bold text-slate-900">Approved by Managing Director / Chairperson</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Executive Management Authorization</p>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body { background: white !important; color: black !important; }
            aside, nav, header, .print\:hidden { display: none !important; }
            #printableReport { box-shadow: none !important; border: none !important; margin: 0 !important; width: 100% !important; }
        }
    </style>
</x-layouts.app>
