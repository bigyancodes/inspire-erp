<x-layouts.app title="Document Verification Desk — Processing & Deployment">
    <div class="space-y-6 max-w-7xl mx-auto"
        x-data="{
            rejectModal: false,
            rejectDocId: null,
            candidateId: null,
            docTitle: '',

            openReject(candId, docId, title) {
                this.candidateId = candId;
                this.rejectDocId = docId;
                this.docTitle = title;
                this.rejectModal = true;
            }
        }">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Document Verification Queue</h1>
                <p class="text-xs text-slate-400 mt-0.5">Central verification desk for candidate passport scans, medical clearance, and police reports.</p>
            </div>
        </div>

        <!-- Metric Badges -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Pending Review</p>
                <p class="text-2xl font-bold text-amber-400 mt-1">{{ $stats['pending'] }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Verified Documents</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1">{{ $stats['verified'] }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Rejected Documents</p>
                <p class="text-2xl font-bold text-rose-400 mt-1">{{ $stats['rejected'] }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Active Files</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $stats['total_current'] }}</p>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
            <form method="GET" action="{{ route('documents.queue') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                <div class="sm:col-span-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Candidate Name, Passport #, Code..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <select name="status" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-300 focus:outline-none focus:border-indigo-500">
                        <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Pending Review Only</option>
                        <option value="verified" {{ $statusFilter === 'verified' ? 'selected' : '' }}>Verified Only</option>
                        <option value="rejected" {{ $statusFilter === 'rejected' ? 'selected' : '' }}>Rejected Only</option>
                        <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All Verification Statuses</option>
                    </select>
                </div>

                <div>
                    <select name="document_type_id" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-300 focus:outline-none focus:border-indigo-500">
                        <option value="">All Document Types</option>
                        @foreach($documentTypes as $type)
                            <option value="{{ $type->id }}" {{ request('document_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center space-x-2">
                    <button type="submit"
                        class="flex-1 bg-slate-800 hover:bg-slate-700 text-white rounded-xl py-2 px-3 text-xs font-semibold transition text-center">
                        Filter
                    </button>
                    @if(request()->anyFilled(['q', 'document_type_id']) || request('status') !== 'pending')
                        <a href="{{ route('documents.queue') }}"
                            class="bg-rose-950/40 hover:bg-rose-900/60 text-rose-400 border border-rose-800/40 rounded-xl py-2 px-3 text-xs font-semibold transition text-center" title="Reset Filters">
                            ✕
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Verification Queue Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 text-slate-400 text-[11px] uppercase tracking-wider font-semibold border-b border-slate-800/80">
                        <tr>
                            <th class="py-3 px-4">Candidate / Code</th>
                            <th class="py-3 px-4">Document Type</th>
                            <th class="py-3 px-4">File Details</th>
                            <th class="py-3 px-4">Uploaded Date & Staff</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Verification Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($documents as $doc)
                            <tr class="hover:bg-slate-800/30 transition">
                                <!-- Candidate -->
                                <td class="py-3 px-4">
                                    <a href="{{ route('candidates.show', $doc->candidate) }}" class="font-semibold text-white hover:text-indigo-400 transition">
                                        {{ $doc->candidate->full_name }}
                                    </a>
                                    <div class="flex items-center space-x-2 text-[10px] text-slate-400 mt-0.5">
                                        <span class="font-mono bg-slate-800/80 px-1 rounded text-slate-300">{{ $doc->candidate->candidate_code }}</span>
                                        <span>•</span>
                                        <span class="font-mono font-medium text-slate-300">{{ $doc->candidate->passport_number }}</span>
                                    </div>
                                </td>

                                <!-- Document Type -->
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-white">{{ $doc->documentType?->name }}</div>
                                    <div class="text-[10px] mt-0.5">
                                        @if($doc->documentType?->is_required)
                                            <span class="text-rose-400 font-bold uppercase">Required</span>
                                        @else
                                            <span class="text-slate-400">Optional</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- File Details -->
                                <td class="py-3 px-4">
                                    <div class="flex items-center space-x-1.5 text-slate-200">
                                        <span class="font-mono text-xs">{{ $doc->original_name }}</span>
                                        <span class="text-[10px] font-mono px-1 rounded bg-slate-800 text-slate-400">v{{ $doc->version }}</span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5 font-mono">
                                        {{ $doc->human_file_size }}
                                        @if($doc->expiry_date)
                                            • Exp: {{ $doc->expiry_date->format('Y-m-d') }}
                                        @endif
                                    </div>
                                </td>

                                <!-- Uploaded Date & Staff -->
                                <td class="py-3 px-4">
                                    <div class="text-slate-300">{{ $doc->created_at->format('M d, Y H:i') }}</div>
                                    <div class="text-[10px] text-slate-400">
                                        by {{ $doc->uploader?->name ?? 'System' }}
                                    </div>
                                </td>

                                <!-- Status -->
                                <td class="py-3 px-4">
                                    @if($doc->verification_status === 'verified')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            ● Verified
                                        </span>
                                    @elseif($doc->verification_status === 'rejected')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20" title="{{ $doc->rejection_reason }}">
                                            ✕ Rejected
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                            ⏳ Pending
                                        </span>
                                    @endif
                                </td>

                                <!-- Verification Actions -->
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end space-x-1.5">
                                        <!-- Preview -->
                                        <a href="{{ route('candidates.documents.preview', [$doc->candidate, $doc]) }}" target="_blank"
                                            class="px-2 py-1 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition" title="Preview Scan">
                                            View
                                        </a>

                                        <!-- Direct Link to Candidate Vault -->
                                        <a href="{{ route('candidates.documents.index', $doc->candidate) }}"
                                            class="px-2 py-1 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition" title="View Full Vault">
                                            Vault
                                        </a>

                                        <!-- Approve -->
                                        @if($doc->verification_status !== 'verified')
                                            <form method="POST" action="{{ route('candidates.documents.verify', [$doc->candidate, $doc]) }}" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-600/20 text-emerald-300 hover:bg-emerald-600/30 border border-emerald-500/30 transition">
                                                    Approve ✓
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Reject -->
                                        @if($doc->verification_status !== 'rejected')
                                            <button type="button" @click="openReject({{ $doc->candidate_id }}, {{ $doc->id }}, '{{ addslashes($doc->candidate->full_name . ' - ' . $doc->documentType?->name) }}')"
                                                class="px-2 py-1 rounded-lg text-xs font-semibold bg-rose-600/20 text-rose-300 hover:bg-rose-600/30 border border-rose-500/30 transition">
                                                Reject ✕
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-slate-500">
                                            ✓
                                        </div>
                                        <p class="text-sm font-medium text-slate-300">No documents in this queue</p>
                                        <p class="text-xs text-slate-500">All candidate documents matching the active criteria have been processed.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($documents->hasPages())
                <div class="p-4 border-t border-slate-800/80 bg-slate-950/40">
                    {{ $documents->links() }}
                </div>
            @endif
        </div>

        <!-- Rejection Reason Modal -->
        <div x-show="rejectModal" x-cloak
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4"
                @click.away="rejectModal = false">
                <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                    <h3 class="text-sm font-bold text-rose-400">Reject Candidate Document</h3>
                    <button type="button" @click="rejectModal = false" class="text-slate-400 hover:text-white text-lg">✕</button>
                </div>

                <p class="text-xs text-slate-300">
                    Document: <strong class="text-white" x-text="docTitle"></strong>. Please provide a clear rejection note:
                </p>

                <form :action="'/candidates/' + candidateId + '/documents/' + rejectDocId + '/reject'" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <textarea name="rejection_reason" rows="3" required placeholder="e.g. Scanned document is blurry, corners cropped, signature missing..."
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-rose-500"></textarea>
                    </div>

                    <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-800">
                        <button type="button" @click="rejectModal = false"
                            class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-xl text-xs font-semibold bg-rose-600 hover:bg-rose-500 text-white shadow-lg shadow-rose-600/30 transition">
                            Confirm Rejection
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.app>
