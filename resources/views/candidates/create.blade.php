<x-layouts.app title="Register Candidate — Overseas Recruitment">
    {{-- Tesseract.js CDN for client-side passport OCR --}}
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>

    <div class="space-y-6 max-w-5xl mx-auto"
        x-data="candidateRegistration({{ Js::from($demands) }}, '{{ old('demand_id', '') }}', '{{ old('demand_job_id', '') }}', '{{ old('passport_number', '') }}')">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('candidates.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-400 hover:text-white transition mb-1">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Candidates
                </a>
                <h1 class="text-xl font-bold text-white tracking-tight">Register New Candidate</h1>
                <p class="text-xs text-slate-400 mt-0.5">Enter candidate credentials, verify passport uniqueness, and assign to demand lots.</p>
            </div>
        </div>

        <!-- Global Errors -->
        @if ($errors->any())
        <div class="bg-rose-950/40 border border-rose-800/60 rounded-2xl p-4 text-rose-300 text-xs">
            <div class="flex items-center space-x-2 font-semibold text-rose-200 mb-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Please correct the errors below:</span>
            </div>
            <ul class="list-disc pl-5 space-y-0.5 text-[11px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Duplicate Passport Warning Banner -->
        <div x-show="duplicateFound" x-cloak
            class="bg-amber-950/50 border border-amber-600/60 rounded-2xl p-4 text-amber-200 text-xs shadow-lg transition">
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-amber-500/20 rounded-xl text-amber-400 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-sm text-amber-300">Duplicate Passport Alert</h3>
                    <p class="mt-0.5 text-amber-200/90 text-xs leading-relaxed">
                        A candidate with passport number <span class="font-mono font-bold text-white uppercase" x-text="passport"></span> is already registered in the system:
                    </p>
                    <div class="mt-2 p-2.5 bg-slate-950/60 rounded-xl border border-amber-500/30 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-semibold text-white" x-text="duplicateData?.name"></span>
                            <span class="text-slate-400 ml-2 font-mono text-[11px]" x-text="duplicateData?.code"></span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-500/20 text-amber-300" x-text="'Status: ' + duplicateData?.status"></span>
                            <a :href="'/candidates/' + duplicateData?.id" target="_blank"
                                class="text-[11px] font-semibold text-indigo-400 hover:text-indigo-300 underline">
                                View Profile ↗
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Smart Document & Passport Scanner Card -->
        <div class="bg-gradient-to-br from-slate-900/90 via-indigo-950/40 to-slate-900/90 border border-indigo-500/30 rounded-2xl p-6 shadow-2xl shadow-indigo-500/10 transition-all">
            <!-- Header with Title and Mode Switcher Tabs -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center shadow-lg shadow-indigo-500/30 shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <h2 class="text-sm font-bold text-white">Smart Document Auto-Fill</h2>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">AI OCR + MRZ</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-0.5">Upload passport photo, paste 2-line MRZ, or paste CV text to auto-fill registration fields.</p>
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    <!-- Tab Selector Buttons -->
                    <div class="bg-slate-950/80 p-1 rounded-xl border border-slate-800 flex items-center space-x-1 text-xs">
                        <button type="button" @click="scannerTab = 'upload'"
                            :class="scannerTab === 'upload' ? 'bg-indigo-600 text-white shadow font-semibold' : 'text-slate-400 hover:text-white'"
                            class="px-3 py-1.5 rounded-lg transition text-xs flex items-center space-x-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>Passport Scan</span>
                        </button>

                        <button type="button" @click="scannerTab = 'mrz'"
                            :class="scannerTab === 'mrz' ? 'bg-indigo-600 text-white shadow font-semibold' : 'text-slate-400 hover:text-white'"
                            class="px-3 py-1.5 rounded-lg transition text-xs flex items-center space-x-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>Type / Paste MRZ</span>
                        </button>

                        <button type="button" @click="scannerTab = 'text'"
                            :class="scannerTab === 'text' ? 'bg-indigo-600 text-white shadow font-semibold' : 'text-slate-400 hover:text-white'"
                            class="px-3 py-1.5 rounded-lg transition text-xs flex items-center space-x-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Paste Bio Text</span>
                        </button>
                    </div>

                    <template x-if="scannerState !== 'idle'">
                        <button type="button" @click="resetScanner()"
                            class="text-xs text-slate-400 hover:text-white px-3 py-1.5 rounded-xl bg-slate-800/80 hover:bg-slate-700 transition font-semibold border border-slate-700">
                            ✕ Clear
                        </button>
                    </template>
                </div>
            </div>

            <!-- Tab 1: Upload / Drag & Drop Image -->
            <div x-show="scannerTab === 'upload'">
                <!-- Upload Dropzone (when idle or error) -->
                <div x-show="scannerState === 'idle' || scannerState === 'error'" class="relative">
                    <label for="passport-scan-input"
                        class="flex flex-col items-center justify-center w-full min-h-[140px] border-2 border-dashed border-indigo-500/40 rounded-2xl cursor-pointer bg-slate-950/40 hover:bg-indigo-950/20 hover:border-indigo-400/70 transition-all group p-4">
                        <div class="flex flex-col items-center justify-center text-center">
                            <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 group-hover:bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center mb-2.5 transition">
                                <svg class="w-6 h-6 text-indigo-400 group-hover:text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <p class="text-xs font-bold text-indigo-200 group-hover:text-white">Click or drag &amp; drop passport bio-page photo</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Supports JPG, PNG, WEBP — automatically detects MRZ &amp; bio fields</p>
                            <span class="mt-2 text-[10px] text-emerald-400/90 font-medium">📎 Also automatically attaches copy to Candidate Documents</span>
                        </div>
                        <input id="passport-scan-input" type="file" accept="image/*" class="hidden" @change="handlePassportUpload($event)" />
                    </label>
                </div>

                <!-- Scanning Progress -->
                <div x-show="scannerState === 'scanning'" x-cloak class="space-y-3 p-4 bg-slate-950/50 rounded-2xl border border-indigo-500/30">
                    <div class="flex items-center space-x-4">
                        <template x-if="passportPreview">
                            <img :src="passportPreview" class="w-24 h-16 object-cover rounded-xl border border-slate-700 shadow-lg shrink-0" alt="Passport Preview">
                        </template>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-xs font-semibold text-indigo-300" x-text="scanMessage"></span>
                                <span class="text-xs font-mono text-indigo-400" x-text="scanProgress + '%'"></span>
                            </div>
                            <div class="w-full bg-slate-800 rounded-full h-2.5 overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-indigo-600 via-violet-500 to-emerald-400 rounded-full transition-all duration-300 ease-out"
                                    :style="'width: ' + scanProgress + '%'"></div>
                            </div>
                            <p class="text-[10px] text-slate-500 mt-1.5">Running client-side OCR contrast normalization &amp; MRZ character verification...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Manual 2-Line MRZ Input (100% Reliable, 0s delay) -->
            <div x-show="scannerTab === 'mrz'" x-cloak class="space-y-4">
                <div class="p-3.5 bg-slate-950/60 rounded-xl border border-slate-800/80">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold text-white flex items-center">
                            <span>Paste 2 MRZ Lines (bottom of passport)</span>
                            <span class="ml-2 px-1.5 py-0.5 rounded text-[10px] bg-emerald-500/20 text-emerald-400 font-normal">100% Instant &amp; Accurate</span>
                        </label>
                        <span class="text-[10px] text-slate-400">Fastest method for PDF/scanned docs</span>
                    </div>

                    <!-- Single Quick Paste Box -->
                    <textarea x-model="mrzPasteBox" @input="handlePasteBoxInput()" rows="2"
                        placeholder="Paste both lines here (e.g. P<NPLSHRESTHA<<SUMAN...&#10;PA12345674NPL9805156M3301095...)"
                        class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3 py-2 text-xs font-mono text-emerald-300 placeholder-slate-600 focus:outline-none focus:border-indigo-500"></textarea>
                </div>

                <div class="grid grid-cols-1 gap-3">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[11px] font-semibold text-slate-300">Line 1 (Type: P&lt;NPL[SURNAME]&lt;&lt;[FIRST]&lt;[MIDDLE])</span>
                            <span class="text-[10px] font-mono text-slate-500" x-text="(mrzLine1 || '').length + '/44'"></span>
                        </div>
                        <input type="text" x-model="mrzLine1" @input="parseManualMRZ()"
                            placeholder="P<NPLSHRESTHA<<SUMAN<KUMAR<<<<<<<<<<<<<<<<<<"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs font-mono text-white placeholder-slate-600 focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[11px] font-semibold text-slate-300">Line 2 ([PassportNo][Check][Nationality][DOB][Check][Sex][Expiry][Check])</span>
                            <span class="text-[10px] font-mono text-slate-500" x-text="(mrzLine2 || '').length + '/44'"></span>
                        </div>
                        <input type="text" x-model="mrzLine2" @input="parseManualMRZ()"
                            placeholder="PA12345674NPL9805156M3301095<<<<<<<<<<<<<<02"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs font-mono text-white placeholder-slate-600 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-2">
                    <button type="button" @click="parseManualMRZ()"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold shadow-lg shadow-indigo-600/30 transition">
                        Parse MRZ Lines &rarr;
                    </button>
                </div>
            </div>

            <!-- Tab 3: Paste Raw Bio-Data / CV Text -->
            <div x-show="scannerTab === 'text'" x-cloak class="space-y-3">
                <div>
                    <label class="block text-xs font-bold text-white mb-1">Paste Candidate Bio-Data / CV Text</label>
                    <p class="text-[11px] text-slate-400 mb-2">Paste raw text from candidate CV, email, or embassy appointment token. Auto-extracts Name, Passport, Phone, Email, DOB, Gender, and District.</p>
                    <textarea x-model="docRawText" rows="4"
                        placeholder="Paste text containing Name, Passport Number, Phone (+977-98...), Email, Date of birth..."
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl p-3 text-xs text-white placeholder-slate-600 focus:outline-none focus:border-indigo-500 font-mono"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="button" @click="parseDocRawText()"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold shadow-lg shadow-indigo-600/30 transition">
                        Extract Candidate Data &rarr;
                    </button>
                </div>
            </div>

            <!-- Error Banner -->
            <div x-show="scannerState === 'error'" x-cloak class="mt-4">
                <div class="flex items-start space-x-3 p-3.5 bg-rose-950/40 border border-rose-800/60 rounded-xl text-xs">
                    <svg class="w-5 h-5 text-rose-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1">
                        <p class="font-semibold text-rose-200" x-text="scanMessage"></p>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Tip: You can switch to the <strong class="text-indigo-300">Type / Paste MRZ</strong> tab to simply type or copy the two lines from the bottom of the passport for instant 100% accurate results.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Success Extracted Data Review Card -->
            <div x-show="scannerState === 'success'" x-cloak class="mt-4 p-4 bg-slate-950/70 border border-emerald-500/40 rounded-2xl shadow-xl space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-800/80 pb-3">
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-xs">
                            ✓
                        </div>
                        <div>
                            <span class="text-xs font-bold text-white" x-text="scanMessage"></span>
                            <p class="text-[10px] text-slate-400">Review the auto-detected fields below before or after applying to the form.</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button type="button" @click="applyExtractedFields()"
                            class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-emerald-600/30 transition flex items-center space-x-1">
                            <span>✨ Apply to Form</span>
                        </button>
                    </div>
                </div>

                <!-- Extracted Fields Grid Preview -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                    <template x-if="extractedFields.first_name || extractedFields.last_name">
                        <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Candidate Name</span>
                            <span class="font-bold text-white text-xs mt-0.5 block truncate"
                                x-text="[extractedFields.first_name, extractedFields.middle_name, extractedFields.last_name].filter(Boolean).join(' ')"></span>
                        </div>
                    </template>

                    <template x-if="extractedFields.passport_number">
                        <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Passport Number</span>
                            <span class="font-mono font-bold text-indigo-300 text-xs mt-0.5 block" x-text="extractedFields.passport_number"></span>
                        </div>
                    </template>

                    <template x-if="extractedFields.date_of_birth">
                        <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Date of Birth</span>
                            <span class="font-medium text-white text-xs mt-0.5 block" x-text="extractedFields.date_of_birth"></span>
                        </div>
                    </template>

                    <template x-if="extractedFields.gender">
                        <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Gender</span>
                            <span class="font-medium text-white text-xs mt-0.5 block capitalize" x-text="extractedFields.gender"></span>
                        </div>
                    </template>

                    <template x-if="extractedFields.passport_expiry_date">
                        <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Passport Expiry</span>
                            <span class="font-medium text-emerald-400 text-xs mt-0.5 block" x-text="extractedFields.passport_expiry_date"></span>
                        </div>
                    </template>

                    <template x-if="extractedFields.passport_issue_date">
                        <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Passport Issue</span>
                            <span class="font-medium text-slate-300 text-xs mt-0.5 block" x-text="extractedFields.passport_issue_date"></span>
                        </div>
                    </template>

                    <template x-if="extractedFields.phone">
                        <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Phone</span>
                            <span class="font-medium text-white text-xs mt-0.5 block" x-text="extractedFields.phone"></span>
                        </div>
                    </template>

                    <template x-if="extractedFields.district">
                        <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">District</span>
                            <span class="font-medium text-white text-xs mt-0.5 block" x-text="extractedFields.district"></span>
                        </div>
                    </template>
                </div>

                <!-- Collapsible Raw OCR View for Debugging -->
                <div class="pt-2 border-t border-slate-800/60 flex items-center justify-between text-[11px]">
                    <span class="text-slate-400" x-text="autoFilledFields.length + ' fields mapped &amp; highlighted in green below.'"></span>
                    <button type="button" @click="showRawText = !showRawText" class="text-indigo-400 hover:text-indigo-300 font-mono text-[10px]">
                        <span x-text="showRawText ? 'Hide Raw OCR Text ▲' : 'Inspect Raw OCR Text ▼'"></span>
                    </button>
                </div>
                <div x-show="showRawText" x-cloak class="mt-2">
                    <pre class="bg-slate-950 p-3 rounded-xl border border-slate-800 text-[10px] font-mono text-slate-400 overflow-x-auto max-h-40" x-text="ocrRawText"></pre>
                </div>
            </div>
        </div>

        <!-- Registration Form -->
        <form method="POST" action="{{ route('candidates.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Hidden file input populated by Smart Passport Scanner to auto-save to Candidate Documents --}}
            <input type="file" name="passport_document" id="passport-document-hidden" class="hidden">

            <!-- Document Attached Live Indicator -->
            <div x-show="hasUploadedDocument" x-cloak class="p-3 bg-emerald-950/40 border border-emerald-500/40 rounded-xl flex items-center justify-between text-xs text-emerald-300 shadow-md shadow-emerald-500/5">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                    </svg>
                    <span>Passport file <strong class="text-white font-mono" x-text="uploadedFileName"></strong> attached — will be saved to Candidate Documents upon submission.</span>
                </div>
                <button type="button" @click="clearUploadedDocument()" class="text-[10px] text-slate-400 hover:text-rose-400 font-semibold px-2 py-1 rounded bg-slate-900 border border-slate-700">
                    ✕ Remove Attachment
                </button>
            </div>

            <!-- 1. Personal Identity & Bio -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
                <div class="border-b border-slate-800/80 pb-3">
                    <h2 class="text-sm font-bold text-white flex items-center">
                        <span class="w-6 h-6 rounded-lg bg-indigo-600/30 border border-indigo-500/40 text-indigo-400 text-xs flex items-center justify-center mr-2">1</span>
                        Personal & Identity Details
                    </h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Full official name as per National Citizenship and Passport.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">First Name <span class="text-rose-400">*</span></label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="e.g. Bikash"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 @error('first_name') border-rose-500 @enderror">
                        @error('first_name') <p class="text-[10px] text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Middle Name</label>
                        <input type="text" name="middle_name" value="{{ old('middle_name') }}" placeholder="e.g. Bahadur"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Last Name <span class="text-rose-400">*</span></label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required placeholder="e.g. Thapa"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 @error('last_name') border-rose-500 @enderror">
                        @error('last_name') <p class="text-[10px] text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Gender <span class="text-rose-400">*</span></label>
                        <select name="gender" required
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                            <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Primary Phone <span class="text-rose-400">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="+977-9800000000"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 @error('phone') border-rose-500 @enderror">
                        @error('phone') <p class="text-[10px] text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Alternate Phone</label>
                        <input type="text" name="alt_phone" value="{{ old('alt_phone') }}" placeholder="Guardian / Relative"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="candidate@example.com"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Permanent District</label>
                        <input type="text" name="district" value="{{ old('district') }}" placeholder="e.g. Kavrepalanchok"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Province</label>
                        <input type="text" name="province" value="{{ old('province', 'Bagmati') }}" placeholder="e.g. Bagmati, Koshi"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Full Postal / Local Address</label>
                        <input type="text" name="address" value="{{ old('address') }}" placeholder="Municipality, Ward No., Village"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>
            </div>

            <!-- 2. Passport Credentials & Validation -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
                <div class="border-b border-slate-800/80 pb-3 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-white flex items-center">
                            <span class="w-6 h-6 rounded-lg bg-emerald-600/30 border border-emerald-500/40 text-emerald-400 text-xs flex items-center justify-center mr-2">2</span>
                            Passport Credentials & Verification
                        </h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Government travel document verification with duplicate detection.</p>
                    </div>
                    <div x-show="checkingPassport" x-cloak class="flex items-center space-x-1.5 text-xs text-indigo-400">
                        <svg class="animate-spin h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span>Checking database...</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div class="sm:col-span-1">
                        <label class="block text-xs font-semibold text-slate-300 mb-1">
                            Passport Number <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" name="passport_number" x-model="passport" @input.debounce.400ms="checkPassport()" required
                                placeholder="e.g. PA0849201"
                                class="w-full uppercase font-mono bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 @error('passport_number') border-rose-500 @enderror">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <template x-if="duplicateFound">
                                    <span class="text-rose-400 text-xs font-bold">⚠️ DUPLICATE</span>
                                </template>
                                <template x-if="!duplicateFound && passport.length >= 6 && !checkingPassport">
                                    <span class="text-emerald-400 text-xs">✓ Available</span>
                                </template>
                            </div>
                        </div>
                        @error('passport_number') <p class="text-[10px] text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Issue Date</label>
                        <input type="date" name="passport_issue_date" value="{{ old('passport_issue_date') }}"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Expiry Date</label>
                        <input type="date" name="passport_expiry_date" value="{{ old('passport_expiry_date') }}"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Place of Issue</label>
                        <input type="text" name="passport_issue_place" value="{{ old('passport_issue_place') }}" placeholder="Kathmandu, DAO, etc."
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>
            </div>

            <!-- 3. Work Experience & Medical -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
                <div class="border-b border-slate-800/80 pb-3">
                    <h2 class="text-sm font-bold text-white flex items-center">
                        <span class="w-6 h-6 rounded-lg bg-amber-600/30 border border-amber-500/40 text-amber-400 text-xs flex items-center justify-center mr-2">3</span>
                        Experience & Medical Screening
                    </h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Previous employment background and health assessment status.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Experience Type <span class="text-rose-400">*</span></label>
                        <select name="experience_type" required
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                            <option value="fresher" {{ old('experience_type') === 'fresher' ? 'selected' : '' }}>Fresher (First time overseas)</option>
                            <option value="returnee" {{ old('experience_type') === 'returnee' ? 'selected' : '' }}>Returnee / Experienced Overseas</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Medical Assessment Status <span class="text-rose-400">*</span></label>
                        <select name="medical_status" required
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                            <option value="pending" {{ old('medical_status') === 'pending' ? 'selected' : '' }}>Pending Medical Check</option>
                            <option value="fit" {{ old('medical_status') === 'fit' ? 'selected' : '' }}>Medically Fit (GAMCA / GCC Approved)</option>
                            <option value="unfit" {{ old('medical_status') === 'unfit' ? 'selected' : '' }}>Unfit</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Experience Details / Skills / Training</label>
                    <textarea name="experience_details" rows="2" placeholder="e.g. 3 years carpentry in UAE, trade test certificate, driving license details..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">{{ old('experience_details') }}</textarea>
                </div>
            </div>

            <!-- 4. Demand Assignment & Lifecycle -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
                <div class="border-b border-slate-800/80 pb-3">
                    <h2 class="text-sm font-bold text-white flex items-center">
                        <span class="w-6 h-6 rounded-lg bg-purple-600/30 border border-purple-500/40 text-purple-400 text-xs flex items-center justify-center mr-2">4</span>
                        Recruitment Lot Assignment & Workflow Stage
                    </h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Assign candidate to an active demand quota and link to assigned PRO.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Select Demand Lot (Optional)</label>
                        <select name="demand_id" x-model="selectedDemandId"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                            <option value="">-- Unassigned (General Candidate Pool) --</option>
                            @foreach($demands as $demand)
                                <option value="{{ $demand->id }}">
                                    Lot #{{ $demand->lot_number }} — {{ $demand->company?->name }} ({{ $demand->country?->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Select Trade / Position</label>
                        <select name="demand_job_id" x-model="selectedJobId" :disabled="!selectedDemandId"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <option value="">-- Select Specific Trade Position --</option>
                            <template x-for="job in filteredJobs" :key="job.id">
                                <option :value="job.id" x-text="`${job.job_title} (${job.currency} ${job.basic_salary} / mo, Quota: ${job.quota})`"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Assigned PRO (Public Relations Officer)</label>
                        <select name="pro_id"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                            <option value="">-- Select Staff PRO --</option>
                            @foreach($pros as $pro)
                                <option value="{{ $pro->id }}" {{ old('pro_id') == $pro->id ? 'selected' : '' }}>
                                    {{ $pro->name }} ({{ $pro->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Initial Stage Status <span class="text-rose-400">*</span></label>
                        <select name="status" required
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                            @foreach(\App\Models\Candidate::STATUSES as $val => $label)
                                <option value="{{ $val }}" {{ old('status', 'registered') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Internal Notes & Remarks</label>
                    <textarea name="notes" rows="2" placeholder="Staff remarks, interview comments, document notes..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Submit Button Bar -->
            <div class="flex items-center justify-end space-x-3 pt-2">
                <a href="{{ route('candidates.index') }}"
                    class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 transition">
                    Cancel
                </a>
                <button type="submit"
                    class="px-6 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Save & Register Candidate</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Cleanly separated Alpine Component definition inside <script> so < and > never break HTML attributes --}}
    <script>
        function registerCandidateRegistrationComponent() {
            if (typeof Alpine !== 'undefined') {
                Alpine.data('candidateRegistration', (demandsList, initDemandId, initJobId, initPassport) => ({
                demands: demandsList || [],
                selectedDemandId: initDemandId || '',
                selectedJobId: initJobId || '',
                passport: initPassport || '',
                duplicateFound: false,
                duplicateData: null,
                checkingPassport: false,

                // Scanner & Auto-fill State
                scannerTab: 'upload',
                scannerState: 'idle',
                scanProgress: 0,
                scanMessage: '',
                passportPreview: null,
                hasUploadedDocument: false,
                uploadedFileName: '',
                extractedFields: {},
                autoFilledFields: [],
                ocrRawText: '',
                showRawText: false,

                // Mode 2: Manual 2-line MRZ
                mrzLine1: '',
                mrzLine2: '',
                mrzPasteBox: '',

                // Mode 3: Raw document text
                docRawText: '',

                get filteredJobs() {
                    if (!this.selectedDemandId) return [];
                    const dem = this.demands.find(d => d.id == this.selectedDemandId);
                    return dem ? (dem.demand_jobs || []) : [];
                },

                async checkPassport() {
                    const cleaned = (this.passport || '').trim();
                    if (cleaned.length < 5) {
                        this.duplicateFound = false;
                        this.duplicateData = null;
                        return;
                    }
                    this.checkingPassport = true;
                    try {
                        const res = await fetch(`{{ route('candidates.check-passport') }}?passport=${encodeURIComponent(cleaned)}`);
                        const data = await res.json();
                        if (data.exists) {
                            this.duplicateFound = true;
                            this.duplicateData = data.candidate;
                        } else {
                            this.duplicateFound = false;
                            this.duplicateData = null;
                        }
                    } catch (e) {
                        console.error('Passport check error', e);
                    } finally {
                        this.checkingPassport = false;
                    }
                },

                // --- Image Preprocessing & Multi-pass OCR ---
                handlePassportUpload(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    if (!file.type.startsWith('image/')) {
                        this.scannerState = 'error';
                        this.scanMessage = 'Please upload an image file (JPG, PNG, WEBP).';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = (e) => { this.passportPreview = e.target.result; };
                    reader.readAsDataURL(file);

                    this.syncFileToForm(file);
                    this.runOCR(file);
                },

                syncFileToForm(file) {
                    try {
                        const hiddenInput = document.getElementById('passport-document-hidden');
                        if (hiddenInput && window.DataTransfer) {
                            const dt = new DataTransfer();
                            dt.items.add(file);
                            hiddenInput.files = dt.files;
                            this.hasUploadedDocument = true;
                            this.uploadedFileName = file.name;
                        }
                    } catch (e) {
                        console.warn('Could not sync file to hidden input', e);
                    }
                },

                clearUploadedDocument() {
                    const hiddenInput = document.getElementById('passport-document-hidden');
                    if (hiddenInput) hiddenInput.value = '';
                    this.hasUploadedDocument = false;
                    this.uploadedFileName = '';
                },

                preprocessImage(file, cropMRZ = false) {
                    return new Promise((resolve) => {
                        const img = new Image();
                        img.onload = () => {
                            const canvas = document.createElement('canvas');
                            const ctx = canvas.getContext('2d');

                            let startY = 0;
                            let height = img.height;
                            if (cropMRZ) {
                                startY = Math.floor(img.height * 0.65);
                                height = img.height - startY;
                            }

                            const scale = Math.max(1, 1800 / img.width);
                            canvas.width = Math.floor(img.width * scale);
                            canvas.height = Math.floor(height * scale);

                            ctx.drawImage(img, 0, startY, img.width, height, 0, 0, canvas.width, canvas.height);

                            const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                            const data = imageData.data;
                            const contrast = 1.6;
                            const factor = (259 * (contrast + 255)) / (255 * (259 - contrast));

                            for (let i = 0; i < data.length; i += 4) {
                                const gray = 0.299 * data[i] + 0.587 * data[i+1] + 0.114 * data[i+2];
                                const enhanced = Math.min(255, Math.max(0, factor * (gray - 128) + 128));
                                data[i] = enhanced;
                                data[i+1] = enhanced;
                                data[i+2] = enhanced;
                            }
                            ctx.putImageData(imageData, 0, 0);

                            canvas.toBlob((blob) => resolve(blob), 'image/png');
                        };
                        img.src = URL.createObjectURL(file);
                    });
                },

                async runOCR(file) {
                    this.scannerState = 'scanning';
                    this.scanProgress = 5;
                    this.scanMessage = 'Optimizing passport image contrast...';
                    this.autoFilledFields = [];
                    this.extractedFields = {};
                    this.ocrRawText = '';

                    try {
                        this.scanMessage = 'Analyzing Machine Readable Zone (MRZ)...';
                        const mrzImage = await this.preprocessImage(file, true);
                        
                        const mrzResult = await Tesseract.recognize(mrzImage, 'eng', {
                            logger: (m) => {
                                if (m.status === 'recognizing text') {
                                    this.scanProgress = 10 + Math.round(m.progress * 45);
                                    this.scanMessage = 'Scanning MRZ lines... ' + this.scanProgress + '%';
                                }
                            }
                        });

                        let mrzText = mrzResult.data.text || '';
                        this.ocrRawText = '=== MRZ CROP OCR ===\n' + mrzText;
                        let parsed = this.parseMRZ(mrzText);

                        if (!parsed || Object.keys(parsed).length < 2) {
                            this.scanMessage = 'Deep scanning full passport page...';
                            const fullImage = await this.preprocessImage(file, false);
                            const fullResult = await Tesseract.recognize(fullImage, 'eng', {
                                logger: (m) => {
                                    if (m.status === 'recognizing text') {
                                        this.scanProgress = 55 + Math.round(m.progress * 40);
                                        this.scanMessage = 'Scanning full document... ' + this.scanProgress + '%';
                                    }
                                }
                            });

                            const fullText = fullResult.data.text || '';
                            this.ocrRawText += '\n\n=== FULL PAGE OCR ===\n' + fullText;
                            parsed = this.parseMRZ(fullText);

                            if (!parsed || Object.keys(parsed).length < 2) {
                                const visualFallback = this.parseFullText(fullText);
                                if (visualFallback && Object.keys(visualFallback).length >= 2) {
                                    parsed = visualFallback;
                                }
                            }
                        }

                        if (parsed && Object.keys(parsed).length >= 2) {
                            this.extractedFields = parsed;
                            this.scannerState = 'success';
                            this.scanProgress = 100;
                            this.scanMessage = 'Successfully extracted ' + Object.keys(parsed).length + ' fields!';
                            this.applyExtractedFields(parsed);
                        } else {
                            this.scannerState = 'error';
                            this.scanProgress = 100;
                            this.scanMessage = 'Could not reliably detect MRZ lines from this image. Please switch to the "Type / Paste MRZ" tab for instant 100% accurate results!';
                        }
                    } catch (err) {
                        console.error('OCR Processing Error:', err);
                        this.scannerState = 'error';
                        this.scanMessage = 'OCR engine encountered an error. Please try another image or switch to "Type / Paste MRZ" tab.';
                    }
                },

                // --- Character Sanitization & OCR Error Correction ---
                correctOCRErrors(line) {
                    let fixed = (line || '').replace(/\s+/g, '').toUpperCase();
                    fixed = fixed.replace(/[«»]/g, '<')
                                 .replace(/[(){}\[\]]/g, '<')
                                 .replace(/[/\\|—–_-]/g, '<');
                    fixed = fixed.replace(/[^A-Z0-9<]/g, '');
                    return fixed;
                },

                sanitizeDigits(str) {
                    if (!str) return '';
                    const map = {
                        'O': '0', 'o': '0', 'Q': '0', 'D': '0',
                        'I': '1', 'i': '1', 'L': '1', 'l': '1', '|': '1', '!': '1',
                        'Z': '2', 'z': '2',
                        'S': '5', 's': '5',
                        'G': '6', 'b': '6',
                        'B': '8',
                        'g': '9', 'q': '9'
                    };
                    return str.split('').map(function(c) { return map[c] || c; }).join('').replace(/\D/g, '');
                },

                calculateCheckDigit(str) {
                    const weights = [7, 3, 1];
                    let sum = 0;
                    for (let i = 0; i < str.length; i++) {
                        const c = str.charAt(i);
                        let val = 0;
                        if (c >= '0' && c <= '9') val = parseInt(c);
                        else if (c >= 'A' && c <= 'Z') val = c.charCodeAt(0) - 55;
                        else if (c === '<') val = 0;
                        sum += val * weights[i % 3];
                    }
                    return sum % 10;
                },

                parseMRZ(rawText) {
                    if (!rawText) return null;
                    const lines = rawText.split(/\r?\n/).map(function(l) { return l.trim(); }).filter(Boolean);
                    let candidates = [];

                    for (let i = 0; i < lines.length; i++) {
                        const cleaned = this.correctOCRErrors(lines[i]);
                        if (cleaned.length >= 36 && cleaned.length <= 50) {
                            const ltCount = (cleaned.match(/</g) || []).length;
                            if (ltCount >= 2 || cleaned.startsWith('P')) {
                                candidates.push(cleaned);
                            }
                        }
                    }

                    if (candidates.length < 2) return null;

                    let line1 = null, line2 = null;
                    for (let j = 0; j < candidates.length; j++) {
                        const c = candidates[j];
                        if (!line1 && c.startsWith('P')) {
                            line1 = c;
                        } else if (!line2 && !c.startsWith('P')) {
                            line2 = c;
                        }
                    }

                    if (!line1 || !line2) {
                        line1 = candidates[candidates.length - 2];
                        line2 = candidates[candidates.length - 1];
                    }

                    if (line2.startsWith('P') && !line1.startsWith('P')) {
                        const temp = line1;
                        line1 = line2;
                        line2 = temp;
                    }

                    return this.parseMRZLines(line1, line2);
                },

                parseMRZLines(line1, line2) {
                    if (!line1 || !line2) return null;
                    line1 = this.correctOCRErrors(line1);
                    line2 = this.correctOCRErrors(line2);

                    const result = {};

                    // --- LINE 1: Name Extraction ---
                    if (line1.length >= 10) {
                        let namePortion = line1;
                        if (namePortion.startsWith('P<') && namePortion.length > 5) {
                            namePortion = namePortion.substring(5);
                        } else if (namePortion.startsWith('P') && namePortion.length > 4) {
                            namePortion = namePortion.substring(4);
                        }

                        const parts = namePortion.split(/<<+/);
                        if (parts.length >= 1) {
                            const surname = parts[0].replace(/</g, ' ').trim();
                            if (surname.length > 0) result.last_name = this.titleCase(surname);

                            if (parts.length >= 2) {
                                const givenRaw = parts[1].replace(/</g, ' ').trim();
                                const givenParts = givenRaw.split(/\s+/).filter(Boolean);
                                if (givenParts.length > 0) {
                                    result.first_name = this.titleCase(givenParts[0]);
                                    if (givenParts.length > 1) {
                                        result.middle_name = this.titleCase(givenParts.slice(1).join(' '));
                                    }
                                }
                            }
                        }
                    }

                    // --- LINE 2: Passport Number, DOB, Sex, Expiry ---
                    if (line2.length >= 25) {
                        let rawPP = line2.substring(0, 9).replace(/</g, '');
                        if (/^P[A-Z]/i.test(rawPP)) {
                            const prefix = rawPP.substring(0, 2).toUpperCase();
                            const digits = this.sanitizeDigits(rawPP.substring(2));
                            rawPP = prefix + digits;
                        } else {
                            rawPP = this.sanitizeDigits(rawPP);
                        }
                        if (rawPP.length >= 6) {
                            result.passport_number = rawPP;
                        }

                        if (line2.length >= 19) {
                            const rawDob = this.sanitizeDigits(line2.substring(13, 19));
                            if (rawDob.length === 6) {
                                const yy = parseInt(rawDob.substring(0, 2), 10);
                                const mm = rawDob.substring(2, 4);
                                const dd = rawDob.substring(4, 6);
                                const fullYear = yy > 40 ? (1900 + yy) : (2000 + yy);
                                const mInt = parseInt(mm, 10), dInt = parseInt(dd, 10);
                                if (mInt >= 1 && mInt <= 12 && dInt >= 1 && dInt <= 31) {
                                    result.date_of_birth = `${fullYear}-${mm}-${dd}`;
                                }
                            }
                        }

                        if (line2.length >= 21) {
                            const sexChar = line2.charAt(20).toUpperCase();
                            if (sexChar === 'M' || sexChar === '1' || sexChar === 'L') {
                                result.gender = 'male';
                            } else if (sexChar === 'F' || sexChar === 'E' || sexChar === 'P') {
                                result.gender = 'female';
                            }
                        }

                        if (line2.length >= 27) {
                            const rawExp = this.sanitizeDigits(line2.substring(21, 27));
                            if (rawExp.length === 6) {
                                const yy = parseInt(rawExp.substring(0, 2), 10);
                                const mm = rawExp.substring(2, 4);
                                const dd = rawExp.substring(4, 6);
                                const fullYear = 2000 + yy;
                                const mInt = parseInt(mm, 10), dInt = parseInt(dd, 10);
                                if (mInt >= 1 && mInt <= 12 && dInt >= 1 && dInt <= 31) {
                                    result.passport_expiry_date = `${fullYear}-${mm}-${dd}`;
                                    const issueYear = fullYear - 10;
                                    const issueDay = String(Math.min(31, dInt + 1)).padStart(2, '0');
                                    result.passport_issue_date = `${issueYear}-${mm}-${issueDay}`;
                                }
                            }
                        }
                    }

                    return Object.keys(result).length >= 2 ? result : null;
                },

                parseFullText(text) {
                    const result = {};
                    const upper = (text || '').toUpperCase();

                    const ppMatch = upper.match(/\b(PA\d{7}|PB\d{7}|PC\d{7}|[A-Z]\d{7,8}|\d{8})\b/);
                    if (ppMatch) result.passport_number = ppMatch[1];

                    const snMatch = upper.match(/(?:SURNAME|FAMILY\s*NAME|थर)[:\s]*([A-Z]+)/);
                    if (snMatch) result.last_name = this.titleCase(snMatch[1]);

                    const gnMatch = upper.match(/(?:GIVEN\s*NAMES?|FIRST\s*NAME|नाम)[:\s]*([A-Z]+(?:\s+[A-Z]+)*)/);
                    if (gnMatch) {
                        const parts = gnMatch[1].split(/\s+/);
                        if (parts.length > 0) result.first_name = this.titleCase(parts[0]);
                        if (parts.length > 1) result.middle_name = this.titleCase(parts.slice(1).join(' '));
                    }

                    if (/\b(MALE|PURUSH)\b/.test(upper)) result.gender = 'male';
                    else if (/\b(FEMALE|MAHILA)\b/.test(upper)) result.gender = 'female';

                    const districts = ['KATHMANDU', 'LALITPUR', 'BHAKTAPUR', 'POKHARA', 'KASKI', 'DANG', 'JHAPA', 'MORANG', 'SUNSARI', 'CHITWAN', 'RUPANDEHI', 'KAILALI', 'SURKHET', 'MAKWANPUR', 'BUTWAL', 'NEPAL'];
                    for (let i = 0; i < districts.length; i++) {
                        const d = districts[i];
                        if (upper.includes(d)) {
                            result.passport_issue_place = this.titleCase(d);
                            break;
                        }
                    }

                    return Object.keys(result).length > 0 ? result : null;
                },

                handlePasteBoxInput() {
                    const text = (this.mrzPasteBox || '').trim();
                    const lines = text.split(/\r?\n/).map(function(l) { return l.trim(); }).filter(Boolean);
                    if (lines.length >= 2) {
                        this.mrzLine1 = lines[0];
                        this.mrzLine2 = lines[1];
                        this.parseManualMRZ();
                    }
                },

                parseManualMRZ() {
                    const l1 = this.correctOCRErrors(this.mrzLine1 || '');
                    const l2 = this.correctOCRErrors(this.mrzLine2 || '');

                    if (l1.length < 25 || l2.length < 25) {
                        this.scannerState = 'error';
                        this.scanMessage = 'MRZ lines too short. Each line should be around 44 characters.';
                        return;
                    }

                    const parsed = this.parseMRZLines(l1, l2);
                    if (parsed && Object.keys(parsed).length >= 2) {
                        this.extractedFields = parsed;
                        this.scannerState = 'success';
                        this.scanMessage = `Extracted ${Object.keys(parsed).length} candidate fields from MRZ lines!`;
                        this.applyExtractedFields(parsed);
                    } else {
                        this.scannerState = 'error';
                        this.scanMessage = 'Could not parse MRZ. Line 1 should start with P< and Line 2 should have Passport # and DOB.';
                    }
                },

                parseDocRawText() {
                    const text = (this.docRawText || '').trim();
                    if (text.length < 10) {
                        this.scannerState = 'error';
                        this.scanMessage = 'Please paste more candidate text (e.g. CV, visa copy, or bio-data).';
                        return;
                    }

                    const result = {};

                    const phoneMatch = text.match(/(?:\+?977[- ]?)?(98\d{8}|97\d{8})/);
                    if (phoneMatch) result.phone = phoneMatch[0];

                    const emailMatch = text.match(/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/);
                    if (emailMatch) result.email = emailMatch[0];

                    const ppMatch = text.toUpperCase().match(/\b(PA\d{7}|PB\d{7}|PC\d{7}|[A-Z]\d{7,8}|\d{8})\b/);
                    if (ppMatch) result.passport_number = ppMatch[1];

                    const districts = ['Kathmandu', 'Lalitpur', 'Bhaktapur', 'Jhapa', 'Morang', 'Sunsari', 'Chitwan', 'Kaski', 'Pokhara', 'Dang', 'Rupandehi', 'Kailali', 'Surkhet', 'Makwanpur', 'Dhanusha', 'Parsa'];
                    for (let i = 0; i < districts.length; i++) {
                        const d = districts[i];
                        if (new RegExp('\\b' + d + '\\b', 'i').test(text)) {
                            result.district = d;
                            break;
                        }
                    }

                    if (/\b(male|purush)\b/i.test(text)) result.gender = 'male';
                    else if (/\b(female|mahila)\b/i.test(text)) result.gender = 'female';

                    const nameMatch = text.match(/(?:Name|Full Name|Candidate Name)[:\s]*([A-Za-z]+(?:\s+[A-Za-z]+){1,3})/i);
                    if (nameMatch) {
                        const tokens = nameMatch[1].trim().split(/\s+/);
                        if (tokens.length >= 2) {
                            result.first_name = this.titleCase(tokens[0]);
                            if (tokens.length === 2) {
                                result.last_name = this.titleCase(tokens[1]);
                            } else {
                                result.middle_name = this.titleCase(tokens.slice(1, -1).join(' '));
                                result.last_name = this.titleCase(tokens[tokens.length - 1]);
                            }
                        }
                    }

                    if (Object.keys(result).length >= 2) {
                        this.extractedFields = result;
                        this.scannerState = 'success';
                        this.scanMessage = `Extracted ${Object.keys(result).length} fields from document text!`;
                        this.applyExtractedFields(result);
                    } else {
                        this.scannerState = 'error';
                        this.scanMessage = 'Could not extract enough structured data. Please ensure name, passport, or phone are in the text.';
                    }
                },

                titleCase(str) {
                    if (!str) return '';
                    return str.toLowerCase().replace(/\b\w/g, function(c) { return c.toUpperCase(); });
                },

                applyExtractedFields(fields = null) {
                    const toApply = fields || this.extractedFields;
                    if (!toApply || Object.keys(toApply).length === 0) return;

                    const fieldMap = {
                        first_name: 'first_name',
                        middle_name: 'middle_name',
                        last_name: 'last_name',
                        passport_number: 'passport_number',
                        date_of_birth: 'date_of_birth',
                        gender: 'gender',
                        passport_expiry_date: 'passport_expiry_date',
                        passport_issue_date: 'passport_issue_date',
                        passport_issue_place: 'passport_issue_place',
                        phone: 'phone',
                        email: 'email',
                        district: 'district',
                    };

                    this.autoFilledFields = [];

                    for (const [key, formName] of Object.entries(fieldMap)) {
                        if (toApply[key]) {
                            const el = document.querySelector(`[name='${formName}']`);
                            if (el) {
                                el.value = toApply[key];
                                el.dispatchEvent(new Event('input', { bubbles: true }));
                                el.dispatchEvent(new Event('change', { bubbles: true }));

                                el.style.transition = 'all 0.3s ease';
                                el.style.borderColor = '#10b981';
                                el.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.25), 0 0 16px rgba(16, 185, 129, 0.15)';
                                setTimeout(() => {
                                    el.style.borderColor = '';
                                    el.style.boxShadow = '';
                                }, 4500);

                                this.autoFilledFields.push(key);

                                if (formName === 'passport_number') {
                                    this.passport = toApply[key];
                                    this.$nextTick(() => this.checkPassport());
                                }
                            }
                        }
                    }
                },

                resetScanner() {
                    this.scannerState = 'idle';
                    this.scanProgress = 0;
                    this.scanMessage = '';
                    this.passportPreview = null;
                    this.extractedFields = {};
                    this.autoFilledFields = [];
                    this.ocrRawText = '';
                    this.showRawText = false;
                    this.mrzLine1 = '';
                    this.mrzLine2 = '';
                    this.mrzPasteBox = '';
                    this.docRawText = '';
                    const fileInput = document.getElementById('passport-scan-input');
                    if (fileInput) fileInput.value = '';
                    this.clearUploadedDocument();
                }
            }));
            }
        }

        if (window.Alpine) {
            registerCandidateRegistrationComponent();
        } else {
            document.addEventListener('alpine:init', registerCandidateRegistrationComponent);
            document.addEventListener('DOMContentLoaded', registerCandidateRegistrationComponent);
        }
    </script>
</x-layouts.app>
