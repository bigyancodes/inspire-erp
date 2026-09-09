<x-layouts.app title="Print PRO Performance Report — Inspire ERP">
    <div class="max-w-6xl mx-auto space-y-4">
        <!-- Print Trigger Bar -->
        <div class="flex items-center justify-between print:hidden">
            <a href="{{ route('reports.pro-performance', request()->query()) }}" class="text-xs text-slate-400 hover:text-white transition">
                &larr; Back to Interactive Report
            </a>
            <button type="button" onclick="window.print()"
                class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-1.5 rounded-xl text-xs transition shadow-lg shadow-indigo-600/20 flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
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
                    <p class="text-[11px] text-slate-600">Public Relations Officer (PRO) Performance &amp; Commission Audit</p>
                </div>
                <div class="text-right">
                    <div class="inline-block bg-slate-950 text-white px-3 py-1 text-xs font-black tracking-widest uppercase rounded">
                        PRO PERFORMANCE AUDIT
                    </div>
                    <p class="text-[11px] text-slate-600 mt-1">Generated: <strong>{{ now()->format('d M Y, H:i') }}</strong></p>
                </div>
            </div>

            <!-- Table -->
            <table class="w-full text-[11px] text-left">
                <thead>
                    <tr class="border-b-2 border-slate-300 text-slate-700 uppercase text-[10px] tracking-wider font-bold">
                        <th class="py-2">Agent / PRO Name</th>
                        <th class="py-2">Contact Details</th>
                        <th class="py-2 text-center">Sourced</th>
                        <th class="py-2 text-center">Selected</th>
                        <th class="py-2 text-center">Visa Stage</th>
                        <th class="py-2 text-center">Deployed</th>
                        <th class="py-2 text-center">Conv. Rate</th>
                        <th class="py-2 text-right">Earned (NPR)</th>
                        <th class="py-2 text-right">Paid (NPR)</th>
                        <th class="py-2 text-right">Pending (NPR)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @php
                        $cumSourced = 0;
                        $cumSelected = 0;
                        $cumVisa = 0;
                        $cumDeployed = 0;
                        $cumEarned = 0;
                        $cumPaid = 0;
                        $cumPending = 0;
                    @endphp
                    @foreach($pros as $pro)
                        @php
                            $cumSourced += $pro->total_sourced;
                            $cumSelected += $pro->total_selected;
                            $cumVisa += $pro->total_visa;
                            $cumDeployed += $pro->total_deployed;
                            $cumEarned += $pro->commissions_earned;
                            $cumPaid += $pro->commissions_paid;
                            $cumPending += $pro->commissions_pending;
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="py-2 font-bold text-slate-950">{{ $pro->name }}</td>
                            <td class="py-2 text-slate-600">{{ $pro->email }} {{ $pro->phone ? '• '.$pro->phone : '' }}</td>
                            <td class="py-2 text-center font-semibold">{{ $pro->total_sourced }}</td>
                            <td class="py-2 text-center">{{ $pro->total_selected }}</td>
                            <td class="py-2 text-center">{{ $pro->total_visa }}</td>
                            <td class="py-2 text-center font-bold">{{ $pro->total_deployed }}</td>
                            <td class="py-2 text-center font-mono">{{ $pro->conversion_rate }}%</td>
                            <td class="py-2 text-right font-mono font-bold">{{ number_format($pro->commissions_earned, 2) }}</td>
                            <td class="py-2 text-right font-mono text-emerald-700">{{ number_format($pro->commissions_paid, 2) }}</td>
                            <td class="py-2 text-right font-mono font-semibold {{ $pro->commissions_pending > 0 ? 'text-amber-700' : 'text-slate-400' }}">{{ number_format($pro->commissions_pending, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t-2 border-slate-900 font-bold bg-slate-50 text-[11px]">
                    <tr>
                        <td colspan="2" class="py-2 text-right uppercase">Cumulative Totals:</td>
                        <td class="py-2 text-center">{{ $cumSourced }}</td>
                        <td class="py-2 text-center">{{ $cumSelected }}</td>
                        <td class="py-2 text-center">{{ $cumVisa }}</td>
                        <td class="py-2 text-center">{{ $cumDeployed }}</td>
                        <td class="py-2 text-center font-mono">{{ $cumSourced > 0 ? round(($cumDeployed / $cumSourced) * 100, 1) : 0 }}%</td>
                        <td class="py-2 text-right font-mono">{{ number_format($cumEarned, 2) }}</td>
                        <td class="py-2 text-right font-mono text-emerald-800">{{ number_format($cumPaid, 2) }}</td>
                        <td class="py-2 text-right font-mono text-amber-800">{{ number_format($cumPending, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            <!-- Signatures Section -->
            <div class="grid grid-cols-3 gap-8 mt-12 pt-8 border-t border-slate-300 text-center text-xs text-slate-600">
                <div>
                    <div class="border-b border-slate-400 w-36 mx-auto mb-1"></div>
                    <p class="font-bold text-slate-800">Prepared By</p>
                    <p class="text-[10px]">Operations / PRO Coordinator</p>
                </div>
                <div>
                    <div class="border-b border-slate-400 w-36 mx-auto mb-1"></div>
                    <p class="font-bold text-slate-800">Audited By</p>
                    <p class="text-[10px]">Finance &amp; Accounts Manager</p>
                </div>
                <div>
                    <div class="border-b border-slate-400 w-36 mx-auto mb-1"></div>
                    <p class="font-bold text-slate-800">Approved By</p>
                    <p class="text-[10px]">Executive Director</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
