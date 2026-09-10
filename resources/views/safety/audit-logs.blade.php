<x-layouts.app title="Safety Audit Logs — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header & Breadcrumbs -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-200">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-200">System Safety</span>
                    <span>/</span>
                    <span class="text-indigo-400 font-semibold">Audit Logs</span>
                </div>
                <h1 class="text-2xl font-bold text-white mt-1">Immutable Activity &amp; Audit Trail</h1>
                <p class="text-xs text-slate-400 mt-0.5">Comprehensive chronological log of critical administrative, financial, and recruitment events.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('safety.trash') }}"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center">
                    <svg class="w-4 h-4 mr-1.5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Trash Bin &rarr;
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

        <!-- Telemetry Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Audited Events</p>
                    <div class="w-8 h-8 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-white mt-2">{{ number_format($stats['total_events']) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Full historical audit count</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Actions Logged Today</p>
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-emerald-400 mt-2">{{ number_format($stats['events_today']) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Real-time daily telemetry</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Distinct Staff Monitored</p>
                    <div class="w-8 h-8 rounded-xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center text-purple-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-purple-400 mt-2">{{ $stats['active_staff_audited'] }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Staff accounts with logged activity</p>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <form method="GET" action="{{ route('safety.audit-logs') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Search Keywords</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search description, entity, user, IP..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Action Type</label>
                    <select name="action" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="">All Actions</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Staff Member</label>
                    <select name="user_id" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="">All Staff</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }} ({{ $user->role }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end space-x-2">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 px-3 rounded-xl text-xs transition">
                        Filter Logs
                    </button>
                    <a href="{{ route('safety.audit-logs') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white p-2 rounded-xl text-xs transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Audit Log Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-sm" x-data="{ selectedLog: null, modalOpen: false }">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-900/90 border-b border-slate-800 text-[10px] uppercase font-bold text-slate-400 tracking-wider">
                        <tr>
                            <th class="py-3.5 px-4">Timestamp</th>
                            <th class="py-3.5 px-4">User / Actor</th>
                            <th class="py-3.5 px-4">Action</th>
                            <th class="py-3.5 px-4">Target Entity</th>
                            <th class="py-3.5 px-4">Description</th>
                            <th class="py-3.5 px-4">IP &amp; Client</th>
                            <th class="py-3.5 px-4 text-right">Details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($logs as $log)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="py-3 px-4 font-mono text-[11px] text-slate-400 whitespace-nowrap">
                                    {{ $log->created_at->format('Y-m-d H:i:s') }}
                                    <span class="block text-[10px] text-slate-500">{{ $log->created_at->diffForHumans() }}</span>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-6 h-6 rounded-lg bg-indigo-600/20 text-indigo-400 font-bold text-[10px] flex items-center justify-center">
                                            {{ substr($log->user_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white truncate max-w-[130px]">{{ $log->user_name }}</p>
                                            <span class="text-[10px] font-mono uppercase text-slate-400">{{ $log->user_role }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-medium border
                                        @if(str_contains($log->action, 'create')) bg-emerald-500/10 text-emerald-400 border-emerald-500/20
                                        @elseif(str_contains($log->action, 'update')) bg-sky-500/10 text-sky-400 border-sky-500/20
                                        @elseif(str_contains($log->action, 'delete') || str_contains($log->action, 'reject')) bg-rose-500/10 text-rose-400 border-rose-500/20
                                        @elseif(str_contains($log->action, 'approve')) bg-teal-500/10 text-teal-400 border-teal-500/20
                                        @else bg-slate-800 text-slate-300 border-slate-700 @endif">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap font-medium text-slate-200">
                                    {{ $log->entity_name ?? '—' }}
                                </td>
                                <td class="py-3 px-4 max-w-xs truncate text-slate-300">
                                    {{ $log->description }}
                                </td>
                                <td class="py-3 px-4 font-mono text-[10px] text-slate-400 whitespace-nowrap">
                                    {{ $log->ip_address ?? '127.0.0.1' }}
                                </td>
                                <td class="py-3 px-4 text-right whitespace-nowrap">
                                    @if($log->old_values || $log->new_values)
                                        <button type="button"
                                            @click="selectedLog = {{ json_encode($log) }}; modalOpen = true"
                                            class="text-indigo-400 hover:text-indigo-300 text-xs font-semibold hover:underline">
                                            View Diff &rarr;
                                        </button>
                                    @else
                                        <span class="text-slate-600 text-[11px]">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-500">
                                    No audit log events found matching the filter criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($logs->hasPages())
                <div class="p-4 border-t border-slate-800/80 bg-slate-900/40">
                    {{ $logs->links() }}
                </div>
            @endif

            <!-- Payload Diff Modal -->
            <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
                <div @click.outside="modalOpen = false" class="bg-slate-900 border border-slate-800 rounded-2xl max-w-2xl w-full p-6 shadow-2xl space-y-4 max-h-[85vh] flex flex-col">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                        <div>
                            <h3 class="text-base font-bold text-white" x-text="selectedLog?.action + ' Event Payload'"></h3>
                            <p class="text-xs text-slate-400" x-text="'Target: ' + (selectedLog?.entity_name || 'N/A')"></p>
                        </div>
                        <button @click="modalOpen = false" class="text-slate-400 hover:text-white p-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="flex-1 overflow-y-auto space-y-4 pr-1 text-xs">
                        <template x-if="selectedLog?.old_values">
                            <div>
                                <span class="font-bold text-rose-400 uppercase text-[10px] tracking-wider block mb-1">Previous Values (Before Change):</span>
                                <pre class="p-3 rounded-xl bg-slate-950 border border-slate-800 font-mono text-[11px] text-slate-300 overflow-x-auto" x-text="JSON.stringify(selectedLog.old_values, null, 2)"></pre>
                            </div>
                        </template>

                        <template x-if="selectedLog?.new_values">
                            <div>
                                <span class="font-bold text-emerald-400 uppercase text-[10px] tracking-wider block mb-1">New Values (After Change):</span>
                                <pre class="p-3 rounded-xl bg-slate-950 border border-slate-800 font-mono text-[11px] text-slate-300 overflow-x-auto" x-text="JSON.stringify(selectedLog.new_values, null, 2)"></pre>
                            </div>
                        </template>
                    </div>

                    <div class="pt-3 border-t border-slate-800 flex justify-end">
                        <button type="button" @click="modalOpen = false" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold transition">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
