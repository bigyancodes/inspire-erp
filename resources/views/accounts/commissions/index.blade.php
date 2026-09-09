<x-layouts.app title="PRO Commissions &amp; Agent Payouts — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">
                    {{ $isPro ? 'My Referral Commissions' : 'PRO Commissions &amp; Agent Payouts' }}
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    {{ $isPro ? 'Personal recruitment commission ledger, verified allowances, and disbursement status.' : 'Commission disbursements for Public Relations Officers (PROs) and sourcing field agents.' }}
                </p>
            </div>
            <div class="flex items-center space-x-3">
                @if(! $isPro)
                    <a href="{{ route('accounts.index') }}"
                        class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700/80 px-3 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                        &larr; Accounts Hub
                    </a>

                    <a href="{{ route('accounts.commissions.create') }}"
                        class="bg-indigo-600 hover:bg-indigo-500 text-white px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-lg shadow-indigo-600/20">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Log PRO Commission
                    </a>
                @endif
            </div>
        </div>

        <!-- Metric Badges -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Earned (Approved &amp; Paid)</p>
                <p class="text-2xl font-bold text-white mt-1">NPR {{ number_format($totalEarned, 2) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Total recognized entitlement</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Paid / Disbursed</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1">NPR {{ number_format($totalPaid, 2) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Transferred or cashed out</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Pending Review / Approval</p>
                <p class="text-2xl font-bold text-amber-400 mt-1">NPR {{ number_format($totalPending, 2) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Under audit verification</p>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <form method="GET" action="{{ route('accounts.commissions.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Search term -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Search</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Voucher #, candidate, PRO..."
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                </div>

                <!-- Status filter -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Status</label>
                    <select name="status" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        <option value="">All Statuses</option>
                        @foreach(\App\Models\ProCommission::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- PRO filter (only if not a PRO) -->
                @if(! $isPro)
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">PRO Staff Member</label>
                    <select name="pro_id" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        <option value="">All PRO Staff</option>
                        @foreach($pros as $pro)
                            <option value="{{ $pro->id }}" {{ request('pro_id') == $pro->id ? 'selected' : '' }}>{{ $pro->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <!-- Actions -->
                <div class="flex items-end space-x-2 {{ $isPro ? 'lg:col-span-2' : '' }}">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 rounded-xl text-xs transition">
                        Filter
                    </button>
                    <a href="{{ route('accounts.commissions.index') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold px-3 py-2 rounded-xl text-xs transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Commissions Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/80 text-slate-400 border-b border-slate-800 text-[11px] uppercase tracking-wider font-semibold">
                        <tr>
                            <th class="py-3.5 px-4">Commission Voucher #</th>
                            @if(! $isPro)
                                <th class="py-3.5 px-4">PRO Officer</th>
                            @endif
                            <th class="py-3.5 px-4">Candidate Recruited</th>
                            <th class="py-3.5 px-4">Commission (NPR)</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4">Date / Remarks</th>
                            @if(! $isPro)
                                <th class="py-3.5 px-4 text-right">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($commissions as $commission)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-indigo-400">{{ $commission->commission_number }}</span>
                                </td>
                                @if(! $isPro)
                                    <td class="py-3.5 px-4">
                                        <div class="font-medium text-white">{{ $commission->pro?->name }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $commission->pro?->email }}</div>
                                    </td>
                                @endif
                                <td class="py-3.5 px-4">
                                    @if($commission->candidate)
                                        <div class="font-medium text-white">{{ $commission->candidate->full_name }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">
                                            {{ $commission->candidate->candidate_code }}
                                            @if($commission->candidate->demand)
                                                • {{ $commission->candidate->demand->company?->name }}
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-slate-500 italic">No candidate linked</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-sm text-white">
                                        {{ number_format($commission->amount, 2) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if($commission->isPaid())
                                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2 py-0.5 rounded text-[10px] font-mono uppercase font-semibold">
                                            Paid Out
                                        </span>
                                    @elseif($commission->isApproved())
                                        <span class="bg-sky-500/10 text-sky-400 border border-sky-500/20 px-2 py-0.5 rounded text-[10px] font-mono uppercase font-semibold">
                                            Approved (Unpaid)
                                        </span>
                                    @elseif($commission->isPending())
                                        <span class="bg-amber-500/10 text-amber-400 border border-amber-500/20 px-2 py-0.5 rounded text-[10px] font-mono uppercase font-semibold">
                                            Pending Audit
                                        </span>
                                    @else
                                        <span class="bg-rose-500/10 text-rose-400 border border-rose-500/20 px-2 py-0.5 rounded text-[10px] font-mono uppercase font-semibold">
                                            Rejected
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="text-slate-400">{{ $commission->created_at?->format('d M Y') }}</div>
                                    @if($commission->remarks)
                                        <div class="text-[11px] text-slate-300 mt-0.5">{{ $commission->remarks }}</div>
                                    @endif
                                    @if($commission->expense)
                                        <div class="text-[10px] text-teal-400 font-mono mt-0.5">Exp: {{ $commission->expense->expense_number }}</div>
                                    @endif
                                </td>
                                @if(! $isPro)
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end space-x-2">
                                            @if($commission->isPending() && auth()->user()->hasRole(['head', 'superuser']))
                                                <!-- Approve Form -->
                                                <form action="{{ route('accounts.commissions.approve', $commission) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="bg-sky-600/20 hover:bg-sky-600 text-sky-300 hover:text-white border border-sky-500/30 px-2.5 py-1 rounded-lg text-xs font-semibold transition">
                                                        Approve
                                                    </button>
                                                </form>
                                            @endif

                                            @if($commission->isApproved() && auth()->user()->hasRole(['account', 'head', 'superuser']))
                                                <!-- Pay Out Form -->
                                                <form action="{{ route('accounts.commissions.pay', $commission) }}" method="POST" class="inline" onsubmit="return confirm('Confirm payout of NPR {{ number_format($commission->amount, 2) }} to {{ $commission->pro?->name }}? This will record an official agency expense.');">
                                                    @csrf
                                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-2.5 py-1 rounded-lg text-xs font-semibold transition shadow-md shadow-emerald-600/20">
                                                        Disburse / Pay
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isPro ? 5 : 7 }}" class="text-center py-10 text-slate-500">
                                    No commission vouchers found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($commissions->hasPages())
                <div class="p-4 border-t border-slate-800/80">
                    {{ $commissions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
