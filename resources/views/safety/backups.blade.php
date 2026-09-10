<x-layouts.app title="Backups & Disaster Recovery — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header & Breadcrumbs -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-200">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-200">System Safety</span>
                    <span>/</span>
                    <span class="text-indigo-400 font-semibold">Disaster Recovery &amp; Backups</span>
                </div>
                <h1 class="text-2xl font-bold text-white mt-1">Disaster Recovery &amp; Backup Center</h1>
                <p class="text-xs text-slate-400 mt-0.5">Automated database snapshots, private candidate document packaging, and cloud replication.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <!-- Trigger DB Backup -->
                <form method="POST" action="{{ route('safety.backups.database') }}">
                    @csrf
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-3.5 py-2 rounded-xl text-xs transition shadow-lg shadow-indigo-600/20 flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2 1.5 3 3.5 3h9c2 0 3.5-1 3.5-3V7c0-2-1.5-3-3.5-3h-9C5.5 4 4 5 4 7zM9 12h6m-6 4h6m-6-8h6" />
                        </svg>
                        Snapshot Database Now
                    </button>
                </form>

                <!-- Trigger Docs Backup -->
                <form method="POST" action="{{ route('safety.backups.documents') }}">
                    @csrf
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-3.5 py-2 rounded-xl text-xs transition shadow-lg shadow-emerald-600/20 flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                        </svg>
                        Archive Documents Now
                    </button>
                </form>

                <a href="{{ route('safety.audit-logs') }}"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-3.5 py-2 rounded-xl text-xs font-semibold transition">
                    Audit Logs &rarr;
                </a>
            </div>
        </div>

        <!-- Telemetry & Status Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Database Snapshots</p>
                    <div class="w-8 h-8 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2 1.5 3 3.5 3h9c2 0 3.5-1 3.5-3V7c0-2-1.5-3-3.5-3h-9C5.5 4 4 5 4 7z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-white mt-2">{{ $stats['db_backups_count'] }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Available recovery points</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Document Archives</p>
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-emerald-400 mt-2">{{ $stats['doc_backups_count'] }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Packaged dossiers &amp; receipts</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Storage Occupied</p>
                    <div class="w-8 h-8 rounded-xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center text-purple-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-purple-400 mt-2">{{ $stats['total_size_formatted'] }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Compressed backup volume</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Google Drive Status</p>
                    <div class="w-8 h-8 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z" />
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-bold text-amber-400 mt-2 font-mono">
                    {{ env('GOOGLE_DRIVE_BACKUP_ENABLED', false) ? '● CLOUD SYNC ACTIVE' : '○ STAGED FOR SYNC' }}
                </p>
                <p class="text-[11px] text-slate-500 mt-1">Folder: {{ env('GOOGLE_DRIVE_FOLDER_ID', 'INSPIRE_DRIVE_BACKUPS') }}</p>
            </div>
        </div>

        <!-- Section 1: Database Snapshots -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-5 border-b border-slate-800/80 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-white tracking-wide">Database Backup Snapshots</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Self-contained database snapshots. Use Test Restore to verify sound schema and table integrity.</p>
                </div>
                <span class="text-xs font-mono bg-slate-800 text-slate-300 px-2 py-1 rounded-lg">
                    Total: {{ count($dbBackups) }} snapshots
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-900/90 border-b border-slate-800 text-[10px] uppercase font-bold text-slate-400 tracking-wider">
                        <tr>
                            <th class="py-3.5 px-4">Creation Time</th>
                            <th class="py-3.5 px-4">Snapshot Filename</th>
                            <th class="py-3.5 px-4">Archive Size</th>
                            <th class="py-3.5 px-4">Notes / Trigger</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($dbBackups as $backup)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="py-3.5 px-4 whitespace-nowrap font-mono text-[11px] text-slate-400">
                                    {{ $backup['created_at']->format('Y-m-d H:i:s') }}
                                    <span class="block text-[10px] text-slate-500">{{ $backup['created_at']->diffForHumans() }}</span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-mono font-bold text-white">
                                    {{ $backup['filename'] }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-mono text-emerald-400">
                                    {{ $backup['size_formatted'] }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-400 max-w-xs truncate">
                                    {{ $backup['metadata']['description'] ?? 'Automated backup' }}
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-2">
                                        <!-- Test Restore Button -->
                                        <form method="POST" action="{{ route('safety.backups.test-restore', ['filename' => $backup['filename']]) }}">
                                            @csrf
                                            <button type="submit"
                                                onclick="return confirm('Execute disaster recovery verification test on this database snapshot?')"
                                                class="px-2.5 py-1.5 rounded-lg bg-teal-600/20 hover:bg-teal-600/30 text-teal-300 border border-teal-500/30 text-[11px] font-semibold transition flex items-center">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Test Restore
                                            </button>
                                        </form>

                                        <!-- Download Button -->
                                        <a href="{{ route('safety.backups.download', ['type' => 'db', 'filename' => $backup['filename']]) }}"
                                            class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-[11px] font-semibold transition flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                            Download
                                        </a>

                                        @if(auth()->user()->isSuperuser())
                                            <!-- Delete Button -->
                                            <form method="POST" action="{{ route('safety.backups.destroy', ['type' => 'db', 'filename' => $backup['filename']]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    onclick="return confirm('Delete this backup snapshot?')"
                                                    class="p-1.5 rounded-lg text-slate-500 hover:text-rose-400 hover:bg-rose-500/10 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-500">
                                    No database backup snapshots created yet. Click "Snapshot Database Now" above.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 2: Candidate Documents Archives -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-5 border-b border-slate-800/80 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-white tracking-wide">Candidate Documents &amp; Vouchers Archives</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Offsite ZIP packages containing passport scans, medical reports, visa copies, and expense vouchers.</p>
                </div>
                <span class="text-xs font-mono bg-slate-800 text-slate-300 px-2 py-1 rounded-lg">
                    Total: {{ count($docBackups) }} archives
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-900/90 border-b border-slate-800 text-[10px] uppercase font-bold text-slate-400 tracking-wider">
                        <tr>
                            <th class="py-3.5 px-4">Creation Time</th>
                            <th class="py-3.5 px-4">Archive Filename</th>
                            <th class="py-3.5 px-4">File Count</th>
                            <th class="py-3.5 px-4">Archive Size</th>
                            <th class="py-3.5 px-4">Cloud Status</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($docBackups as $backup)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="py-3.5 px-4 whitespace-nowrap font-mono text-[11px] text-slate-400">
                                    {{ $backup['created_at']->format('Y-m-d H:i:s') }}
                                    <span class="block text-[10px] text-slate-500">{{ $backup['created_at']->diffForHumans() }}</span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-mono font-bold text-white">
                                    {{ $backup['filename'] }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-mono text-slate-300">
                                    {{ $backup['metadata']['file_count'] ?? '—' }} files
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-mono text-emerald-400">
                                    {{ $backup['size_formatted'] }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono border
                                        {{ ($backup['metadata']['google_status'] ?? '') === 'synced_to_google_drive' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-slate-800 text-slate-400 border-slate-700' }}">
                                        {{ $backup['metadata']['google_status'] ?? 'staged_locally' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('safety.backups.download', ['type' => 'docs', 'filename' => $backup['filename']]) }}"
                                            class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-[11px] font-semibold transition flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                            Download ZIP
                                        </a>

                                        @if(auth()->user()->isSuperuser())
                                            <form method="POST" action="{{ route('safety.backups.destroy', ['type' => 'docs', 'filename' => $backup['filename']]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    onclick="return confirm('Delete this document backup archive?')"
                                                    class="p-1.5 rounded-lg text-slate-500 hover:text-rose-400 hover:bg-rose-500/10 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-500">
                                    No documents backup archives created yet. Click "Archive Documents Now" above.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
