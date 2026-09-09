<x-layouts.app title="Print Demand Realization Report — Inspire ERP">
    <div class="max-w-6xl mx-auto space-y-4">
        <!-- Print Trigger Bar -->
        <div class="flex items-center justify-between print:hidden">
            <a href="{{ route('reports.demands', request()->query()) }}" class="text-xs text-slate-400 hover:text-white transition">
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
                    <p class="text-[11px] text-slate-600">Operations &amp; Demand Realization Management System</p>
                </div>
                <div class="text-right">
                    <div class="inline-block bg-slate-950 text-white px-3 py-1 text-xs font-black tracking-widest uppercase rounded">
                        DEMAND QUOTA REALIZATION REPORT
                    </div>
                    <p class="text-[11px] text-slate-600 mt-1">Generated: <strong>{{ now()->format('d M Y, H:i') }}</strong></p>
                    <p class="text-[11px] text-slate-600">Total Demands: <strong>{{ $demands->count() }}</strong></p>
                </div>
            </div>

            <!-- Table -->
            <table class="w-full text-[11px] text-left">
                <thead>
                    <tr class="border-b-2 border-slate-300 text-slate-700 uppercase text-[10px] tracking-wider font-bold">
                        <th class="py-2">Lot Number</th>
                        <th class="py-2">Demand Code</th>
                        <th class="py-2">Employer</th>
                        <th class="py-2">Country</th>
                        <th class="py-2 text-center">Quota</th>
                        <th class="py-2 text-center">Selected</th>
                        <th class="py-2 text-center">Visa</th>
                        <th class="py-2 text-center">Deployed</th>
                        <th class="py-2 text-center">Fulfillment</th>
                        <th class="py-2 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @php
                        $totQuota = 0;
                        $totSelected = 0;
                        $totVisa = 0;
                        $totDeployed = 0;
                    @endphp
                    @foreach($demands as $d)
                        @php
                            $quota = (int) $d->total_quota;
                            $selected = (int) $d->selected_count;
                            $visa = (int) $d->visa_count;
                            $deployed = (int) $d->deployed_count;
                            $rate = $quota > 0 ? round(($deployed / $quota) * 100) : 0;

                            $totQuota += $quota;
                            $totSelected += $selected;
                            $totVisa += $visa;
                            $totDeployed += $deployed;
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="py-2 font-mono font-bold">{{ $d->lot_number ?: '—' }}</td>
                            <td class="py-2 font-mono text-slate-600">{{ $d->demand_code }}</td>
                            <td class="py-2 font-semibold">{{ $d->company->name ?? '—' }}</td>
                            <td class="py-2">{{ $d->country->name ?? '—' }}</td>
                            <td class="py-2 text-center font-bold">{{ $quota }}</td>
                            <td class="py-2 text-center">{{ $selected }}</td>
                            <td class="py-2 text-center">{{ $visa }}</td>
                            <td class="py-2 text-center font-bold text-slate-900">{{ $deployed }}</td>
                            <td class="py-2 text-center font-mono font-semibold">{{ $rate }}%</td>
                            <td class="py-2 text-right uppercase text-[10px] font-bold">
                                {{ \App\Models\Demand::STATUSES[$d->status] ?? $d->status }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t-2 border-slate-900 font-bold bg-slate-50 text-[11px]">
                    <tr>
                        <td colspan="4" class="py-2 text-right uppercase">Cumulative Totals:</td>
                        <td class="py-2 text-center">{{ $totQuota }}</td>
                        <td class="py-2 text-center">{{ $totSelected }}</td>
                        <td class="py-2 text-center">{{ $totVisa }}</td>
                        <td class="py-2 text-center">{{ $totDeployed }}</td>
                        <td class="py-2 text-center font-mono">{{ $totQuota > 0 ? round(($totDeployed / $totQuota) * 100) : 0 }}%</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>

            <!-- Signatures Section -->
            <div class="grid grid-cols-3 gap-8 mt-12 pt-8 border-t border-slate-300 text-center text-xs text-slate-600">
                <div>
                    <div class="border-b border-slate-400 w-36 mx-auto mb-1"></div>
                    <p class="font-bold text-slate-800">Prepared By</p>
                    <p class="text-[10px]">Operations &amp; Documentation Officer</p>
                </div>
                <div>
                    <div class="border-b border-slate-400 w-36 mx-auto mb-1"></div>
                    <p class="font-bold text-slate-800">Reviewed By</p>
                    <p class="text-[10px]">Documentation Head</p>
                </div>
                <div>
                    <div class="border-b border-slate-400 w-36 mx-auto mb-1"></div>
                    <p class="font-bold text-slate-800">Authorized Signatory</p>
                    <p class="text-[10px]">Inspire Overseas Recruitment Services</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
