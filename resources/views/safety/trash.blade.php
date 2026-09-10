<x-layouts.app title="Safety Trash Bin — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header & Breadcrumbs -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-200">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-200">System Safety</span>
                    <span>/</span>
                    <span class="text-rose-400 font-semibold">Trash Bin</span>
                </div>
                <h1 class="text-2xl font-bold text-white mt-1">Soft-Deleted Data Protection</h1>
                <p class="text-xs text-slate-400 mt-0.5">Accidental deletion recovery center. Restore archived records or permanently purge.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('safety.audit-logs') }}"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center">
                    <svg class="w-4 h-4 mr-1.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Audit Trail &rarr;
                </a>
                <a href="{{ route('safety.backups.index') }}"
                    class="bg-indigo-600 hover:bg-indigo-500 text-white px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-lg shadow-indigo-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    Backups &amp; Disaster Recovery &rarr;
                </a>
            </div>
        </div>

        <!-- Entity Category Tabs -->
        <div class="flex flex-wrap items-center gap-2 border-b border-slate-800 pb-3">
            @php
                $tabs = [
                    'candidate' => ['label' => 'Candidates', 'count' => $counts['candidate']],
                    'demand' => ['label' => 'Demands & Quotas', 'count' => $counts['demand']],
                    'company' => ['label' => 'Companies / Employers', 'count' => $counts['company']],
                    'expense' => ['label' => 'Expense Vouchers', 'count' => $counts['expense']],
                    'payment' => ['label' => 'Receipt Payments', 'count' => $counts['payment']],
                    'commission' => ['label' => 'PRO Commissions', 'count' => $counts['commission']],
                ];
            @endphp

            @foreach($tabs as $key => $tab)
                <a href="{{ route('safety.trash', ['type' => $key]) }}"
                    class="inline-flex items-center space-x-2 px-3.5 py-2 rounded-xl text-xs font-semibold transition
                    {{ $selectedType === $key ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'bg-slate-900/80 text-slate-400 hover:bg-slate-800 hover:text-slate-200 border border-slate-800' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono {{ $selectedType === $key ? 'bg-white/20 text-white' : 'bg-slate-800 text-slate-400' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <!-- Trashed Items Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-900/90 border-b border-slate-800 text-[10px] uppercase font-bold text-slate-400 tracking-wider">
                        <tr>
                            <th class="py-3.5 px-4">Deleted At</th>
                            <th class="py-3.5 px-4">Identifier / Name</th>
                            <th class="py-3.5 px-4">Key Attributes</th>
                            <th class="py-3.5 px-4">Original Creation</th>
                            <th class="py-3.5 px-4 text-right">Safety Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($items as $item)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="py-3.5 px-4 whitespace-nowrap font-mono text-[11px] text-rose-400">
                                    {{ $item->deleted_at->format('Y-m-d H:i:s') }}
                                    <span class="block text-[10px] text-slate-500">{{ $item->deleted_at->diffForHumans() }}</span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-bold text-white">
                                        @if($selectedType === 'candidate')
                                            {{ $item->full_name }}
                                            <span class="block text-[10px] font-mono text-slate-400">{{ $item->candidate_code }} • Passport: {{ $item->passport_number }}</span>
                                        @elseif($selectedType === 'demand')
                                            {{ $item->title }}
                                            <span class="block text-[10px] font-mono text-emerald-400">Lot #{{ $item->lot_number }} • Code: {{ $item->demand_code }}</span>
                                        @elseif($selectedType === 'company')
                                            {{ $item->name }}
                                            <span class="block text-[10px] text-slate-400">{{ $item->country?->name ?? 'Overseas Employer' }}</span>
                                        @elseif($selectedType === 'expense')
                                            {{ $item->title }}
                                            <span class="block text-[10px] font-mono text-amber-400">Voucher #{{ $item->expense_number }} • NPR {{ number_format($item->amount, 2) }}</span>
                                        @elseif($selectedType === 'payment')
                                            Receipt #{{ $item->payment_number }}
                                            <span class="block text-[10px] font-mono text-emerald-400">NPR {{ number_format($item->amount, 2) }} • {{ $item->payment_method }}</span>
                                        @elseif($selectedType === 'commission')
                                            Commission #{{ $item->id }}
                                            <span class="block text-[10px] font-mono text-indigo-400">NPR {{ number_format($item->amount, 2) }}</span>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-400">
                                    @if($selectedType === 'candidate')
                                        Status: <span class="uppercase font-mono text-slate-300">{{ $item->status }}</span>
                                    @elseif($selectedType === 'demand')
                                        Total Quota: <span class="font-mono text-slate-300">{{ $item->total_quota }}</span>
                                    @elseif($selectedType === 'company')
                                        Contact: <span class="text-slate-300">{{ $item->phone ?? $item->email ?? '—' }}</span>
                                    @elseif($selectedType === 'expense')
                                        Category: <span class="text-slate-300">{{ $item->category?->name ?? '—' }}</span>
                                    @elseif($selectedType === 'payment')
                                        Candidate: <span class="text-slate-300">{{ $item->candidate?->full_name ?? '—' }}</span>
                                    @elseif($selectedType === 'commission')
                                        PRO: <span class="text-slate-300">{{ $item->pro?->name ?? '—' }}</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap font-mono text-[10px] text-slate-500">
                                    {{ $item->created_at->format('Y-m-d') }}
                                </td>

                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-2">
                                        <!-- Restore Form -->
                                        <form method="POST" action="{{ route('safety.trash.restore', ['type' => $selectedType, 'id' => $item->id]) }}">
                                            @csrf
                                            <button type="submit"
                                                onclick="return confirm('Restore this {{ $selectedType }} record back to active records?')"
                                                class="px-2.5 py-1.5 rounded-lg bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-300 border border-emerald-500/30 text-[11px] font-semibold transition flex items-center">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                </svg>
                                                Restore
                                            </button>
                                        </form>

                                        @if(auth()->user()->isSuperuser())
                                            <!-- Force Delete (Permanent Purge) Form -->
                                            <form method="POST" action="{{ route('safety.trash.force-delete', ['type' => $selectedType, 'id' => $item->id]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    onclick="return confirm('PERMANENT WARNING: Are you sure you want to permanently purge this record? This action CANNOT be undone!')"
                                                    class="px-2.5 py-1.5 rounded-lg bg-rose-600/10 hover:bg-rose-600/20 text-rose-400 border border-rose-500/20 text-[11px] font-semibold transition flex items-center">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Purge
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-500">
                                    Trash bin is empty for {{ $tabs[$selectedType]['label'] }}. No soft-deleted records.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($items->hasPages())
                <div class="p-4 border-t border-slate-800/80 bg-slate-900/40">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
