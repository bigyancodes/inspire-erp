<x-layouts.app title="Document Requirement Types — Master Data">
    <div class="space-y-6 max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Master Data Management</h1>
                <p class="text-xs text-slate-400 mt-0.5">Manage mandatory candidate verification documents, file limits, and expiry requirements.</p>
            </div>
            <a href="{{ route('superuser.document-types.create') }}"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add Document Type
            </a>
        </div>

        <!-- Master Data Tabs -->
        @include('master-data.partials.tabs')

        <!-- Filters & Search -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
            <form method="GET" action="{{ route('superuser.document-types.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div class="sm:col-span-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search document name or requirement code..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <select name="is_required" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="">All Requirement Types</option>
                        <option value="1" {{ request('is_required') === '1' ? 'selected' : '' }}>Mandatory Only</option>
                        <option value="0" {{ request('is_required') === '0' ? 'selected' : '' }}>Optional Only</option>
                    </select>
                </div>
                <div class="flex items-center space-x-2">
                    <select name="status" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'is_required', 'status']))
                        <a href="{{ route('superuser.document-types.index') }}" class="p-2 text-slate-400 hover:text-slate-200 text-xs">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Document Types Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950/60 border-b border-slate-800/80 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Document Name</th>
                            <th class="px-6 py-3.5">Code</th>
                            <th class="px-6 py-3.5">Requirement</th>
                            <th class="px-6 py-3.5">Expiry Tracking</th>
                            <th class="px-6 py-3.5">Max Size / Formats</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-slate-300">
                        @forelse($documentTypes as $doc)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-white">{{ $doc->name }}</p>
                                </td>
                                <td class="px-6 py-4 font-mono text-slate-300">
                                    {{ $doc->code }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($doc->is_required)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                            Mandatory
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-slate-800 text-slate-400 border border-slate-700">
                                            Optional
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($doc->has_expiry)
                                        <span class="text-amber-400 flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            Tracks Expiry
                                        </span>
                                    @else
                                        <span class="text-slate-500">No Expiry</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-mono text-slate-400">
                                    <span>{{ $doc->max_file_size_mb }} MB</span>
                                    <span class="text-slate-600 mx-1">/</span>
                                    <span class="text-slate-500 text-[10px]">{{ $doc->allowed_extensions }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($doc->status === 'active')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-800 text-slate-400 border border-slate-700">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('superuser.document-types.edit', $doc) }}"
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('superuser.document-types.toggle-status', $doc) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs transition {{ $doc->status === 'active' ? 'bg-amber-500/10 text-amber-400 hover:bg-amber-500/20 border border-amber-500/30' : 'bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20 border border-emerald-500/30' }}"
                                            onclick="return confirm('Toggle status for {{ $doc->name }}?')">
                                            {{ $doc->status === 'active' ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                    <p class="text-sm">No document types found.</p>
                                    <a href="{{ route('superuser.document-types.create') }}" class="mt-2 inline-block text-xs text-indigo-400 hover:underline">Add your first document type</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($documentTypes->hasPages())
                <div class="px-6 py-4 border-t border-slate-800/80 bg-slate-950/40">
                    {{ $documentTypes->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
