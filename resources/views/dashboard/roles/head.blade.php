<div class="space-y-6">
    <!-- Management Action Alert Strip (If pending approvals) -->
    @if($data['pending_approvals_count'] > 0)
        <div class="bg-amber-500/10 border border-amber-500/30 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-lg shadow-amber-500/5">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-amber-300">Executive Approvals Pending</h4>
                    <p class="text-xs text-amber-200/80">
                        You have <span class="font-bold">{{ $data['pending_approvals_count'] }} expense / commission vouchers</span> awaiting authorized executive verification.
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-2 shrink-0">
                <a href="{{ route('accounts.expenses.index', ['status' => 'pending']) }}"
                    class="bg-amber-600 hover:bg-amber-500 text-white font-semibold px-3 py-1.5 rounded-lg text-xs transition">
                    Review Expenses
                </a>
                <a href="{{ route('accounts.commissions.index', ['status' => 'pending']) }}"
                    class="bg-slate-800 hover:bg-slate-700 text-amber-300 border border-amber-500/30 font-semibold px-3 py-1.5 rounded-lg text-xs transition">
                    Review Commissions
                </a>
            </div>
        </div>
    @endif

    <!-- High-level Executive Funnel & Telemetry -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <!-- Total Registered -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Pipeline</p>
            <p class="text-2xl font-bold text-white mt-2">{{ $data['total_candidates'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Total candidate pool</p>
        </div>

        <!-- Selected -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">2. Selected</p>
            <p class="text-2xl font-bold text-sky-400 mt-2">{{ $data['selected_candidates'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Interview passed</p>
        </div>

        <!-- Visa in Process -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">3. Visa Stage</p>
            <p class="text-2xl font-bold text-purple-400 mt-2">{{ $data['visa_candidates'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Applied / Endorsed</p>
        </div>

        <!-- Deployed -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">4. Deployed</p>
            <p class="text-2xl font-bold text-emerald-400 mt-2">{{ $data['deployed_candidates'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Departed abroad</p>
        </div>

        <!-- Net Financial Margin -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm col-span-2 sm:col-span-1">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Net Surplus</p>
            <p class="text-2xl font-bold {{ $data['net_surplus'] >= 0 ? 'text-indigo-400' : 'text-rose-400' }} mt-2">
                NPR {{ number_format($data['net_surplus'], 0) }}
            </p>
            <p class="text-[11px] text-slate-500 mt-1">Revenue minus expense</p>
        </div>
    </div>

    <!-- Demand Quota Realization Progress Banner -->
    <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
            <div>
                <h3 class="text-xs font-bold text-white uppercase tracking-wider">Demand Lot Quota Realization</h3>
                <p class="text-xs text-slate-400 mt-0.5">Overall approved governmental recruitment quota fulfilled across active lots.</p>
            </div>
            <div class="flex items-center space-x-3 text-xs font-mono">
                <span class="text-slate-300">Fulfilled: <strong class="text-emerald-400">{{ $data['total_quota_fulfilled'] }}</strong> / {{ $data['total_quota_required'] }}</span>
                <span class="text-indigo-400 font-bold font-mono">({{ $data['quota_fulfillment_percent'] }}%)</span>
            </div>
        </div>

        <div class="w-full bg-slate-800 rounded-full h-3 overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-500 via-teal-500 to-emerald-500 h-3 rounded-full transition-all duration-500"
                style="width: {{ min(100, $data['quota_fulfillment_percent']) }}%"></div>
        </div>
    </div>

    <!-- Main Grid: PRO Sourcing Leaderboard & Active Demand Fulfilment -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- PRO Performance Leaderboard -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    <h3 class="text-sm font-bold text-white tracking-wide">PRO Sourcing Leaderboard</h3>
                </div>
                <a href="{{ route('reports.pro-performance') }}" class="text-xs text-indigo-400 hover:underline">Full Scorecard &rarr;</a>
            </div>

            <div class="divide-y divide-slate-800/80">
                @forelse($data['pro_leaderboard'] as $pro)
                    <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-xl bg-slate-800 border border-slate-700/60 flex items-center justify-center font-bold text-white text-xs">
                                {{ substr($pro->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-xs font-bold text-white">{{ $pro->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $pro->email }}</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-4 text-xs font-mono">
                            <div class="text-right">
                                <span class="text-[10px] text-slate-500 uppercase block">Sourced</span>
                                <span class="font-bold text-white">{{ $pro->total_sourced }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] text-slate-500 uppercase block">Selected</span>
                                <span class="font-bold text-sky-400">{{ $pro->total_selected }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] text-slate-500 uppercase block">Deployed</span>
                                <span class="font-bold text-emerald-400">{{ $pro->total_deployed }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No PRO performance data logged yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Active Demands & Lot Quota Fulfilment -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <h3 class="text-sm font-bold text-white tracking-wide">Active Demands Status</h3>
                </div>
                <a href="{{ route('demands.index') }}" class="text-xs text-emerald-400 hover:underline">All Demands &rarr;</a>
            </div>

            <div class="divide-y divide-slate-800/80">
                @forelse($data['demands_snapshot'] as $demand)
                    <div class="py-3 space-y-1.5 first:pt-0 last:pb-0">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('demands.show', $demand) }}" class="font-mono font-bold text-emerald-400 hover:underline">
                                    Lot #{{ $demand->lot_number }}
                                </a>
                                <span class="font-bold text-white">{{ $demand->company?->name }}</span>
                            </div>
                            <span class="text-[11px] text-slate-400">{{ $demand->country?->name }}</span>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-400 font-mono">
                            <span>Fulfilled: {{ $demand->total_quota_fulfilled }} / {{ $demand->total_quota_required }}</span>
                            <span class="text-emerald-400 font-bold">
                                {{ $demand->total_quota_required > 0 ? round(($demand->total_quota_fulfilled / $demand->total_quota_required) * 100) : 0 }}%
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No active demands recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
