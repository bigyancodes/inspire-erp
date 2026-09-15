<x-layouts.app title="Document Checklist & Files — {{ $candidate->full_name }} ({{ $candidate->candidate_code }})">
    <div class="space-y-6 max-w-7xl mx-auto"
        x-data="{
            uploadModal: {{ $errors->any() ? 'true' : 'false' }},
            rejectModal: false,
            rejectDocId: null,
            rejectDocName: '',
            selectedTypeId: '{{ old('document_type_id', '') }}',
            previewModal: false,
            previewUrl: '',
            previewTitle: '',

            openUpload(typeId = '') {
                this.selectedTypeId = typeId ? String(typeId) : '';
                this.uploadModal = true;
            },

            openReject(docId, docName) {
                this.rejectDocId = docId;
                this.rejectDocName = docName;
                this.rejectModal = true;
            },

            openPreview(url, title) {
                this.previewUrl = url;
                this.previewTitle = title;
                this.previewModal = true;
            }
        }">

        <!-- Top Header & Navigation -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('candidates.show', $candidate) }}" class="inline-flex items-center text-xs font-semibold text-slate-400 hover:text-white transition mb-1">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Candidate Dossier
                </a>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-bold text-white tracking-tight">Candidate Document Vault</h1>
                    <span class="px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-indigo-950/80 text-indigo-300 border border-indigo-700/50">
                        {{ $candidate->candidate_code }}
                    </span>
                    <span class="text-sm font-semibold text-slate-300">
                        {{ $candidate->full_name }}
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-1">
                    Passport: <strong class="font-mono text-white">{{ $candidate->passport_number }}</strong>
                    @if($candidate->demand)
                        • Assigned to <span class="text-indigo-400">Lot #{{ $candidate->demand->lot_number }} ({{ $candidate->demandJob?->job_title ?? 'General' }})</span>
                    @endif
                </p>
            </div>

            <div class="flex items-center space-x-2">
                @if(auth()->user()->hasRole(['superuser', 'head', 'documentation', 'pro', 'reception']))
                <button type="button" @click="openUpload('')"
                    class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    Upload Document
                </button>
                @endif
            </div>
        </div>

        <!-- Document Compliance Checklist Summary Card -->
        <div class="bg-gradient-to-r from-slate-900 via-slate-900/90 to-indigo-950/40 border border-slate-800/90 rounded-2xl p-6 shadow-xl">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="space-y-2">
                    <div class="flex items-center space-x-2">
                        @if($compliance['is_compliant'])
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                                ✓ DOCUMENTATION COMPLIANT
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/30">
                                ⚠️ VERIFICATION IN PROGRESS ({{ $compliance['percentage'] }}%)
                            </span>
                        @endif
                        <span class="text-xs text-slate-400">• {{ $compliance['verified_required'] }} of {{ $compliance['total_required'] }} mandatory documents verified</span>
                    </div>
                    <h2 class="text-base font-bold text-white">Government & Embassy Document Compliance</h2>
                    <p class="text-xs text-slate-400 max-w-2xl leading-relaxed">
                        To initiate visa stamping and Ministry of Labour / FEIMS labour permit clearance, all mandatory documents must be uploaded in high-resolution, uncropped format and approved by the Documentation Department.
                    </p>
                </div>

                <!-- Progress Ring / Bar -->
                <div class="flex items-center space-x-4 shrink-0 bg-slate-950/60 p-4 rounded-xl border border-slate-800">
                    <div class="text-right">
                        <div class="text-3xl font-extrabold font-mono {{ $compliance['is_compliant'] ? 'text-emerald-400' : ($compliance['percentage'] >= 50 ? 'text-amber-400' : 'text-rose-400') }}">
                            {{ $compliance['percentage'] }}%
                        </div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Compliance Score</span>
                    </div>
                    <div class="w-32 bg-slate-800 rounded-full h-3 overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500 {{ $compliance['is_compliant'] ? 'bg-emerald-500' : ($compliance['percentage'] >= 50 ? 'bg-amber-500' : 'bg-rose-500') }}"
                            style="width: {{ $compliance['percentage'] }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Checklist Grid: Active Document Types -->
        <div class="space-y-4">
            <h2 class="text-sm font-bold text-slate-300 uppercase tracking-wider">Document Checklist Matrix</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($compliance['items'] as $item)
                    @php
                        $type = $item['type'];
                        $doc = $item['document'];
                        $status = $item['status'];
                    @endphp
                    <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-lg flex flex-col justify-between hover:border-slate-700 transition">
                        <div>
                            <!-- Header of Document Item -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start space-x-3">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-bold shrink-0 mt-0.5
                                        {{ $status === 'verified' ? 'bg-emerald-950/60 border border-emerald-600/40 text-emerald-400' : ($status === 'rejected' ? 'bg-rose-950/60 border border-rose-600/40 text-rose-400' : ($status === 'pending' ? 'bg-amber-950/60 border border-amber-600/40 text-amber-400' : 'bg-slate-800 border border-slate-700 text-slate-400')) }}">
                                        @if($status === 'verified')
                                            ✓
                                        @elseif($status === 'rejected')
                                            ✕
                                        @elseif($status === 'pending')
                                            ⏳
                                        @else
                                            ○
                                        @endif
                                    </div>
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <h3 class="text-sm font-bold text-white">{{ $type->name }}</h3>
                                            @if($type->is_required)
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                                    Required
                                                </span>
                                            @else
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-medium bg-slate-800 text-slate-400">
                                                    Optional
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-400 mt-0.5">
                                            Code: <span class="font-mono text-slate-300">{{ $type->code }}</span>
                                            • Max {{ $type->max_file_size_mb }}MB
                                            • ({{ strtoupper($type->allowed_extensions) }})
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Badge -->
                                <div>
                                    @if($status === 'verified')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                                            ● Verified
                                        </span>
                                    @elseif($status === 'rejected')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/30">
                                            ✕ Rejected
                                        </span>
                                    @elseif($status === 'pending')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/30">
                                            ⏳ Pending Review
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-800 text-slate-400">
                                            Missing File
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Document Details if Uploaded -->
                            @if($doc)
                                <div class="mt-3.5 pt-3.5 border-t border-slate-800/80 space-y-2">
                                    <div class="flex items-center justify-between text-xs">
                                        <div class="flex items-center space-x-2 truncate max-w-xs">
                                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                            </svg>
                                            <span class="text-white font-medium truncate" title="{{ $doc->original_name }}">{{ $doc->original_name }}</span>
                                            <span class="text-[10px] text-slate-400 shrink-0 font-mono">({{ $doc->human_file_size }})</span>
                                        </div>
                                        <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-slate-800 text-slate-300">
                                            v{{ $doc->version }}
                                        </span>
                                    </div>

                                    <!-- Uploaded / Expiry meta -->
                                    <div class="flex flex-wrap items-center justify-between text-[11px] text-slate-400 gap-2">
                                        <div>
                                            Uploaded {{ $doc->created_at->format('M d, Y') }}
                                            @if($doc->uploader)
                                                by {{ $doc->uploader->name }}
                                            @endif
                                        </div>
                                        @if($doc->expiry_date)
                                            <div>
                                                Exp: <span class="font-medium {{ $doc->is_expired ? 'text-rose-400 font-bold' : 'text-slate-300' }}">{{ $doc->expiry_date->format('d M, Y') }}</span>
                                                @if($doc->is_expired)
                                                    <span class="text-rose-400 font-bold">(Expired)</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Rejection Reason Alert if Rejected -->
                                    @if($doc->verification_status === 'rejected' && $doc->rejection_reason)
                                        <div class="p-2.5 bg-rose-950/40 border border-rose-800/50 rounded-xl text-rose-300 text-xs">
                                            <span class="font-bold text-rose-200 block text-[10px] uppercase">Rejection Reason:</span>
                                            <p class="mt-0.5 text-[11px] leading-relaxed">{{ $doc->rejection_reason }}</p>
                                        </div>
                                    @endif

                                    <!-- Verified by info -->
                                    @if($doc->verification_status === 'verified' && $doc->verifier)
                                        <div class="text-[10px] text-emerald-400/90 flex items-center space-x-1">
                                            <span>Approved by {{ $doc->verifier->name }} on {{ $doc->verified_at?->format('M d, Y') }}</span>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="mt-3.5 pt-3.5 border-t border-slate-800/80">
                                    <p class="text-xs text-slate-500 italic">No document file uploaded yet.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Action Bar for Item -->
                        <div class="mt-4 pt-3 border-t border-slate-800/60 flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                @if($doc)
                                    <!-- Preview Button -->
                                    <a href="{{ route('candidates.documents.preview', [$candidate, $doc]) }}" target="_blank"
                                        class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition" title="Preview File">
                                        <svg class="w-3.5 h-3.5 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Preview
                                    </a>

                                    <!-- Download Button -->
                                    <a href="{{ route('candidates.documents.download', [$candidate, $doc]) }}"
                                        class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition" title="Download Original">
                                        <svg class="w-3.5 h-3.5 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        Download
                                    </a>
                                @endif
                            </div>

                            <div class="flex items-center space-x-2">
                                <!-- Verify / Reject Actions (Documentation, Head, Superuser) -->
                                @if($doc && auth()->user()->hasRole(['documentation', 'head', 'superuser']))
                                    @if($doc->verification_status !== 'verified')
                                        <form method="POST" action="{{ route('candidates.documents.verify', [$candidate, $doc]) }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600/20 text-emerald-300 hover:bg-emerald-600/30 border border-emerald-500/30 transition">
                                                Approve ✓
                                            </button>
                                        </form>
                                    @endif

                                    @if($doc->verification_status !== 'rejected')
                                        <button type="button" @click="openReject({{ $doc->id }}, '{{ addslashes($type->name) }}')"
                                            class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-rose-600/20 text-rose-300 hover:bg-rose-600/30 border border-rose-500/30 transition">
                                            Reject ✕
                                        </button>
                                    @endif
                                @endif

                                <!-- Upload / Re-upload Button -->
                                @if(auth()->user()->hasRole(['superuser', 'head', 'documentation', 'pro', 'reception']))
                                    <button type="button" @click="openUpload({{ $type->id }})"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold {{ $doc ? 'bg-slate-800 text-slate-300 hover:bg-slate-700' : 'bg-indigo-600 hover:bg-indigo-500 text-white shadow-md shadow-indigo-600/20' }} transition">
                                        {{ $doc ? 'Upload New Version' : 'Upload File' }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @if($allCurrentDocuments->isNotEmpty())
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
            <h2 class="text-sm font-bold text-slate-300 uppercase tracking-wider">All Saved Document Pages ({{ $allCurrentDocuments->count() }})</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 text-slate-400 text-[10px] uppercase font-semibold border-b border-slate-800">
                        <tr>
                            <th class="py-2.5 px-3">File</th>
                            <th class="py-2.5 px-3">Filing Slot</th>
                            <th class="py-2.5 px-3">Status</th>
                            <th class="py-2.5 px-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach($allCurrentDocuments as $savedDocument)
                            <tr class="hover:bg-slate-800/30">
                                <td class="py-2.5 px-3 font-medium text-white">{{ $savedDocument->original_name }}</td>
                                <td class="py-2.5 px-3">{{ $savedDocument->documentType?->name ?? 'Other Document' }}</td>
                                <td class="py-2.5 px-3 capitalize">{{ $savedDocument->verification_status }}</td>
                                <td class="py-2.5 px-3 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('candidates.documents.preview', [$candidate, $savedDocument]) }}" target="_blank" class="text-indigo-400 hover:underline">Preview</a>
                                    <a href="{{ route('candidates.documents.download', [$candidate, $savedDocument]) }}" class="text-slate-400 hover:text-white">Download</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Historical Superseded Versions Section -->
        @if($previousVersions->isNotEmpty())
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
            <details class="group">
                <summary class="cursor-pointer text-xs font-bold text-slate-400 uppercase tracking-wider flex items-center justify-between">
                    <span>Document Version Audit Trail (Superseded Scans)</span>
                    <span class="transition group-open:rotate-180">▾</span>
                </summary>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-300">
                        <thead class="bg-slate-950/60 text-slate-400 text-[10px] uppercase font-semibold border-b border-slate-800">
                            <tr>
                                <th class="py-2.5 px-3">Document Type</th>
                                <th class="py-2.5 px-3">Version</th>
                                <th class="py-2.5 px-3">File Name</th>
                                <th class="py-2.5 px-3">Uploaded Date</th>
                                <th class="py-2.5 px-3">Uploader</th>
                                <th class="py-2.5 px-3">Prior Status</th>
                                <th class="py-2.5 px-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @foreach($previousVersions as $typeId => $docs)
                                @foreach($docs as $doc)
                                    <tr class="hover:bg-slate-800/30">
                                        <td class="py-2.5 px-3 font-semibold text-white">{{ $doc->documentType?->name }}</td>
                                        <td class="py-2.5 px-3 font-mono text-indigo-400">v{{ $doc->version }}</td>
                                        <td class="py-2.5 px-3 text-slate-300">{{ $doc->original_name }}</td>
                                        <td class="py-2.5 px-3 text-slate-400">{{ $doc->created_at->format('Y-m-d H:i') }}</td>
                                        <td class="py-2.5 px-3 text-slate-400">{{ $doc->uploader?->name ?? 'System' }}</td>
                                        <td class="py-2.5 px-3">
                                            <span class="px-2 py-0.5 rounded text-[10px] capitalize font-medium bg-slate-800 text-slate-400">
                                                {{ $doc->verification_status }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 px-3 text-right space-x-2">
                                            <a href="{{ route('candidates.documents.preview', [$candidate, $doc]) }}" target="_blank" class="text-indigo-400 hover:underline">Preview</a>
                                            <a href="{{ route('candidates.documents.download', [$candidate, $doc]) }}" class="text-slate-400 hover:text-white">Download</a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>
        </div>
        @endif

        <!-- Upload Document Modal -->
        <div x-show="uploadModal" x-cloak
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4"
                @click.away="uploadModal = false">
                <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                    <h3 class="text-sm font-bold text-white">Upload Candidate Document</h3>
                    <button type="button" @click="uploadModal = false" class="text-slate-400 hover:text-white text-lg">✕</button>
                </div>

                <form method="POST" action="{{ route('candidates.documents.store', $candidate) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Select Document Type <span class="text-rose-400">*</span></label>
                        <select name="document_type_id" x-model="selectedTypeId" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                            <option value="">-- Choose Document Type --</option>
                            @foreach($activeTypes as $t)
                                <option :value="'{{ $t->id }}'" value="{{ $t->id }}">
                                    {{ $t->name }} ({{ $t->is_required ? 'Required' : 'Optional' }})
                                </option>
                            @endforeach
                        </select>
                        @error('document_type_id') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Choose File <span class="text-rose-400">*</span></label>
                        <input type="file" name="document_file" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-300 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500">
                        <p class="text-[10px] text-slate-400 mt-1">Allowed formats: PDF, JPG, JPEG, PNG. Files are stored in private encrypted storage.</p>
                        @error('document_file') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Document Expiry Date (if applicable)</label>
                        <input type="date" name="expiry_date" value="{{ old('expiry_date') }}"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                        @error('expiry_date') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Notes / Remarks</label>
                        <textarea name="notes" rows="2" placeholder="e.g. Attested copy from embassy, clear scan..."
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">{{ old('notes') }}</textarea>
                        @error('notes') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-800">
                        <button type="button" @click="uploadModal = false"
                            class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition">
                            Upload & Queue
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Reject Reason Modal -->
        <div x-show="rejectModal" x-cloak
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4"
                @click.away="rejectModal = false">
                <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                    <h3 class="text-sm font-bold text-rose-400">Reject Document Scan</h3>
                    <button type="button" @click="rejectModal = false" class="text-slate-400 hover:text-white text-lg">✕</button>
                </div>

                <p class="text-xs text-slate-300">
                    You are rejecting <strong class="text-white" x-text="rejectDocName"></strong>. Please provide a specific reason so the candidate or receptionist can re-upload a compliant scan:
                </p>

                <form :action="'/candidates/{{ $candidate->id }}/documents/' + rejectDocId + '/reject'" method="POST" class="space-y-4">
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
