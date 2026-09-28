<x-layouts.app title="Register Candidate — Overseas Recruitment">
    <div class="space-y-6 max-w-5xl mx-auto"
        x-data="candidateRegistration({{ Js::from($demands) }}, '{{ old('demand_id', $selectedDemandId ?? '') }}', '{{ old('demand_job_id', $selectedJobId ?? '') }}', '{{ old('passport_number', '') }}', {{ Js::from($documentTypes ?? []) }})">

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
                <p class="text-xs text-slate-400 mt-0.5">Select recruitment lot, enter candidate credentials, verify passport uniqueness, and enroll.</p>
            </div>
        </div>

        @if(!empty($selectedDemandId))
            @php
                $preselectedDemand = $demands->firstWhere('id', (int) $selectedDemandId);
            @endphp
            @if($preselectedDemand)
                <div class="bg-indigo-950/40 border border-indigo-500/40 rounded-2xl p-4 text-xs text-indigo-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-lg shadow-indigo-500/10">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center text-indigo-400 shrink-0 text-base">
                            🏛️
                        </div>
                        <div>
                            <span class="font-bold text-white">Direct Employer Enrollment:</span>
                            <span class="text-slate-300"> Registering candidate directly for <strong>{{ $preselectedDemand->company?->name }}</strong> (Lot #{{ $preselectedDemand->lot_number }} — {{ $preselectedDemand->country?->name }})</span>
                        </div>
                    </div>
                    <a href="{{ route('companies.show', $preselectedDemand->company_id) }}" class="text-[11px] font-semibold text-indigo-300 hover:text-white underline shrink-0">
                        View Employer Dossier ↗
                    </a>
                </div>
            @endif
        @endif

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
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">AI Vision OCR</span>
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <span>Smart Dossier (PDF &amp; Docs)</span>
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
                            ✕ Clear All
                        </button>
                    </template>
                </div>
            </div>

            <!-- Tab 1: Smart Multi-Document & PDF Dossier Scanner -->
            <div x-show="scannerTab === 'upload'" class="space-y-4">
                <!-- Upload Dropzone (when idle or error) -->
                <div x-show="scannerState === 'idle' || scannerState === 'error'" class="relative"
                    @dragover.prevent="dragOver = true"
                    @dragleave.prevent="dragOver = false"
                    @drop.prevent="dragOver = false; handleDossierDrop($event)">
                    <label for="dossier-scan-input"
                        :class="dragOver ? 'border-indigo-400 bg-indigo-950/40 ring-4 ring-indigo-500/20' : 'border-indigo-500/40 bg-slate-950/40 hover:bg-indigo-950/20 hover:border-indigo-400/70'"
                        class="flex flex-col items-center justify-center w-full min-h-[160px] border-2 border-dashed rounded-2xl cursor-pointer transition-all group p-5">
                        <div class="flex flex-col items-center justify-center text-center">
                            <div class="w-14 h-14 rounded-2xl bg-indigo-500/10 group-hover:bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center mb-3 transition">
                                <svg class="w-7 h-7 text-indigo-400 group-hover:text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                            </div>
                            <p class="text-sm font-bold text-indigo-200 group-hover:text-white">
                                Drop Whole Candidate Documents or Click to Browse
                            </p>
                            <p class="text-xs text-slate-300 mt-1 max-w-lg leading-relaxed">
                                Upload <strong>Multi-Page PDFs</strong> or <strong>Multiple Files</strong> at once (Passports, Medical Reports, Police Clearances, Photos, Trade Certificates)
                            </p>
                            <div class="flex flex-wrap items-center justify-center gap-2 mt-3">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-indigo-900/60 text-indigo-300 border border-indigo-700/50">📄 Multi-Page PDF Splitting</span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-violet-900/60 text-violet-300 border border-violet-700/50">🤖 Gemini 2.5 Flash Auto-Classification</span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-900/60 text-emerald-300 border border-emerald-700/50">⚡ Auto-Files Into Dossier</span>
                            </div>
                        </div>
                        <input id="dossier-scan-input" type="file" multiple accept=".pdf,image/jpeg,image/png,image/webp" class="hidden" @change="handleDossierUpload($event)" />
                    </label>
                </div>

                <!-- Scanning Progress -->
                <div x-show="scannerState === 'scanning'" x-cloak class="space-y-3 p-5 bg-slate-950/60 rounded-2xl border border-indigo-500/40 shadow-xl">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-xl bg-indigo-600/20 border border-indigo-500/40 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-indigo-400 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-xs font-bold text-indigo-200" x-text="scanMessage"></span>
                                <span class="text-xs font-mono font-bold text-indigo-400" x-text="scanProgress + '%'"></span>
                            </div>
                            <div class="w-full bg-slate-800 rounded-full h-2.5 overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-indigo-600 via-violet-500 to-emerald-400 rounded-full transition-all duration-300 ease-out"
                                    :style="'width: ' + scanProgress + '%'"></div>
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1.5">Gemini AI is reading documents, classifying types &amp; extracting candidate data...</p>
                        </div>
                    </div>
                </div>

                <!-- AI Classified Dossier Cards Panel -->
                <div x-show="dossierDocs.length > 0" x-cloak class="mt-4 space-y-3 bg-slate-950/70 p-4 rounded-2xl border border-indigo-500/40 shadow-xl">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-800/80 pb-3">
                        <div class="flex items-center space-x-2">
                            <span class="w-6 h-6 rounded-lg bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 flex items-center justify-center text-xs font-bold">✓</span>
                            <h3 class="text-xs font-bold text-white uppercase tracking-wider">
                                AI Classified Documents (<span x-text="dossierDocs.length"></span> Files Ready to File)
                            </h3>
                        </div>
                        <span class="text-[11px] text-indigo-300">Will automatically file into Candidate Dossier upon Save</span>
                    </div>

                    <div x-show="dossierDocs.some(doc => doc.needs_review)" x-cloak class="rounded-lg border border-amber-500/40 bg-amber-950/30 px-3 py-2 text-xs text-amber-200">
                        AI could not classify every page. Check each Filing Slot below before saving the candidate.
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-1">
                        <template x-for="(doc, idx) in dossierDocs" :key="doc.id || ('dossier_card_' + idx + '_' + (doc.document_type_id || idx))">
                            <div class="p-3 bg-slate-900/90 rounded-xl border border-slate-800 flex flex-col justify-between space-y-2.5 hover:border-slate-700 transition">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex items-start space-x-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-950/80 border border-indigo-500/30 flex items-center justify-center text-base shrink-0"
                                            x-text="doc.badge_icon || '📄'"></div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-white truncate" x-text="doc.original_name"></p>
                                            <p class="text-[10px] text-slate-400" x-text="(doc.is_pdf ? 'PDF Document' : 'Image Scan') + ' • ' + doc.file_size_formatted"></p>
                                        </div>
                                    </div>
                                    <button type="button" @click="removeDossierDoc(idx)" class="text-slate-500 hover:text-rose-400 p-1 text-xs transition" title="Remove Document">
                                        ✕
                                    </button>
                                </div>

                                <template x-if="doc.summary">
                                    <div class="text-[11px] px-2 py-1 rounded bg-slate-950 border border-indigo-500/20 text-indigo-300 font-mono truncate" x-text="doc.summary"></div>
                                </template>

                                <div class="grid grid-cols-2 gap-2 pt-1 border-t border-slate-800/60">
                                    <div>
                                        <label class="block text-[10px] font-semibold text-slate-400 mb-0.5">Filing Slot</label>
                                        <select x-model="doc.document_type_id" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-2 py-1 text-xs text-white focus:outline-none focus:border-indigo-500">
                                            <template x-for="t in documentTypes" :key="t.id">
                                                <option :value="t.id" x-text="t.name" :selected="String(doc.document_type_id) === String(t.id)"></option>
                                            </template>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-slate-400 mb-0.5">Expiry Date</label>
                                        <input type="date" x-model="doc.expiry_date" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-2 py-1 text-xs text-white focus:outline-none focus:border-indigo-500">
                                    </div>
                                </div>
                            </div>
                        </template>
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

                    <template x-if="extractedFields.province">
                        <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Province</span>
                            <span class="font-medium text-white text-xs mt-0.5 block" x-text="extractedFields.province"></span>
                        </div>
                    </template>

                    <template x-if="extractedFields.address">
                        <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800 sm:col-span-2">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Address</span>
                            <span class="font-medium text-white text-xs mt-0.5 block truncate" x-text="extractedFields.address"></span>
                        </div>
                    </template>

                    <template x-if="extractedFields.medical_status">
                        <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Medical Status</span>
                            <span class="font-bold text-xs mt-0.5 inline-flex items-center px-1.5 py-0.5 rounded"
                                :class="extractedFields.medical_status.toLowerCase() === 'fit' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400'"
                                x-text="extractedFields.medical_status.toLowerCase() === 'fit' ? '✓ FIT FOR WORK' : '⚠️ ' + extractedFields.medical_status.toUpperCase()"></span>
                        </div>
                    </template>

                    <template x-if="extractedFields.trade_title">
                        <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase block">Detected Trade</span>
                            <span class="font-medium text-amber-300 text-xs mt-0.5 block" x-text="extractedFields.trade_title"></span>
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
        <form method="POST" action="{{ route('candidates.store') }}" enctype="multipart/form-data" class="space-y-6"
            @submit="prepareFormSubmission($event)">
            @csrf

            {{-- JSON Payload for AI-classified Smart Dossier Documents (100% reliable across browsers) --}}
            <input type="hidden" name="dossier_documents_json" id="dossier_documents_json" :value="JSON.stringify(dossierDocs)">
            <input type="hidden" name="dossier_session_token" id="dossier_session_token" :value="sessionToken">

            {{-- Fallback indexed hidden inputs for AI-classified Smart Dossier Documents --}}
            <template x-for="(doc, idx) in dossierDocs" :key="doc.id || ('dossier_input_' + idx + '_' + (doc.document_type_id || idx))">
                <div>
                    <input type="hidden" :name="'dossier_documents[' + idx + '][temp_id]'" :value="doc.temp_id">
                    <input type="hidden" :name="'dossier_documents[' + idx + '][session_token]'" :value="doc.session_token">
                    <input type="hidden" :name="'dossier_documents[' + idx + '][document_type_id]'" :value="doc.document_type_id">
                    <input type="hidden" :name="'dossier_documents[' + idx + '][original_name]'" :value="doc.original_name">
                    <input type="hidden" :name="'dossier_documents[' + idx + '][expiry_date]'" :value="doc.expiry_date || ''">
                </div>
            </template>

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

            <!-- 1. Recruitment Lot & Employer -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
                <div class="border-b border-slate-800/80 pb-3 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-white flex items-center">
                            <span class="w-6 h-6 rounded-lg bg-indigo-600/30 border border-indigo-500/40 text-indigo-400 text-xs flex items-center justify-center mr-2 font-bold">1</span>
                            Recruitment Lot & Employer
                        </h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Select the government Lot Number for this candidate registration.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">
                            Government Lot Number
                        </label>
                        <select name="demand_id" x-model="selectedDemandId" @change="onDemandChange()"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                            <option value="">-- Select Lot Number / Unassigned --</option>
                            @foreach($demands as $demand)
                                <option value="{{ $demand->id }}">
                                    Lot #{{ $demand->lot_number }} — {{ $demand->company?->name }} ({{ $demand->country?->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">
                            Trade / Position
                        </label>
                        <select name="demand_job_id" x-model="selectedJobId" :disabled="!selectedDemandId"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <option value="">-- Select Trade (Optional) --</option>
                            <template x-for="job in filteredJobs" :key="job.id">
                                <option :value="job.id" x-text="job.job_title"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <!-- Clean Info: Company Name, Country, and Lot Number -->
                <template x-if="selectedDemand">
                    <div class="p-3.5 bg-slate-950/70 border border-indigo-500/30 rounded-xl flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-8 h-8 rounded-lg bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold shrink-0">
                                🏢
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 uppercase font-semibold block leading-tight">Company Name</span>
                                <span class="font-bold text-white text-xs" x-text="selectedDemand?.company?.name"></span>
                            </div>
                        </div>

                        <div>
                            <span class="text-[10px] text-slate-400 uppercase font-semibold block leading-tight">Country</span>
                            <span class="font-medium text-slate-200 text-xs" x-text="selectedDemand?.country?.name"></span>
                        </div>

                        <div>
                            <span class="text-[10px] text-slate-400 uppercase font-semibold block leading-tight">Lot Number</span>
                            <span class="font-mono font-bold text-amber-300 text-xs" x-text="'Lot #' + (selectedDemand?.lot_number || '')"></span>
                        </div>

                        <template x-if="selectedJob">
                            <div>
                                <span class="text-[10px] text-slate-400 uppercase font-semibold block leading-tight">Trade Position</span>
                                <span class="font-semibold text-emerald-400 text-xs" x-text="selectedJob?.job_title"></span>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- 2. Personal Identity & Bio -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
                <div class="border-b border-slate-800/80 pb-3">
                    <h2 class="text-sm font-bold text-white flex items-center">
                        <span class="w-6 h-6 rounded-lg bg-violet-600/30 border border-violet-500/40 text-violet-400 text-xs flex items-center justify-center mr-2">2</span>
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
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Primary Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+977-9800000000"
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

            <!-- 3. Passport Credentials & Validation -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
                <div class="border-b border-slate-800/80 pb-3 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-white flex items-center">
                            <span class="w-6 h-6 rounded-lg bg-emerald-600/30 border border-emerald-500/40 text-emerald-400 text-xs flex items-center justify-center mr-2">3</span>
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

            <!-- 4. Work Experience & Medical -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
                <div class="border-b border-slate-800/80 pb-3">
                    <h2 class="text-sm font-bold text-white flex items-center">
                        <span class="w-6 h-6 rounded-lg bg-amber-600/30 border border-amber-500/40 text-amber-400 text-xs flex items-center justify-center mr-2">4</span>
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

            <!-- 5. Staff PRO Assignment & Lifecycle Stage -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl space-y-4">
                <div class="border-b border-slate-800/80 pb-3">
                    <h2 class="text-sm font-bold text-white flex items-center">
                        <span class="w-6 h-6 rounded-lg bg-sky-600/30 border border-sky-500/40 text-sky-400 text-xs flex items-center justify-center mr-2 font-bold">5</span>
                        PRO Assignment & Workflow Stage
                    </h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Assign handling staff PRO and set initial recruitment pipeline status.</p>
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
    <script src="{{ asset('vendor/pdf-lib/pdf-lib.min.js') }}"></script>
    <script>
        function registerCandidateRegistrationComponent() {
            if (typeof Alpine !== 'undefined') {
                Alpine.data('candidateRegistration', (demandsList, initDemandId, initJobId, initPassport, docTypesList) => ({
                demands: demandsList || [],
                documentTypes: docTypesList || [],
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
                dragOver: false,
                dossierDocs: [],
                sessionToken: '',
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

                get selectedDemand() {
                    if (!this.selectedDemandId) return null;
                    return this.demands.find(d => String(d.id) === String(this.selectedDemandId)) || null;
                },

                get selectedJob() {
                    if (!this.selectedJobId || !this.selectedDemand) return null;
                    return (this.selectedDemand.demand_jobs || []).find(j => String(j.id) === String(this.selectedJobId)) || null;
                },

                get filteredJobs() {
                    if (!this.selectedDemand) return [];
                    return this.selectedDemand.demand_jobs || [];
                },

                onDemandChange() {
                    const jobs = this.filteredJobs;
                    if (!jobs.some(j => String(j.id) === String(this.selectedJobId))) {
                        this.selectedJobId = '';
                    }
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

                // --- Smart Multi-Document & PDF Dossier Upload & Splitting ---
                async handleDossierDrop(event) {
                    const files = event.dataTransfer ? event.dataTransfer.files : [];
                    if (files.length > 0) {
                        await this.processDossierFiles(Array.from(files));
                    }
                },

                async handleDossierUpload(event) {
                    const files = event.target.files ? Array.from(event.target.files) : [];
                    if (files.length > 0) {
                        await this.processDossierFiles(files);
                    }
                },

                async processDossierFiles(rawFiles) {
                    if (!rawFiles || rawFiles.length === 0) return;

                    const files = Array.from(rawFiles);
                    this.scannerState = 'scanning';
                    this.scanProgress = 20;
                    this.scanMessage = `Uploading ${files.length} document(s) for Gemini Multimodal Analysis...`;
                    this.autoFilledFields = [];

                    // Progress pulse ticker while AI is analyzing
                    let progressInterval = setInterval(() => {
                        if (this.scanProgress < 85 && this.scannerState === 'scanning') {
                            this.scanProgress += 5;
                        }
                    }, 1200);

                    try {
                        const formData = new FormData();
                        let pageCount = 0;

                        for (const file of files) {
                            if (!/\.pdf$/i.test(file.name)) {
                                formData.append('files[]', file);
                                pageCount++;
                                continue;
                            }

                            if (!window.PDFLib) {
                                throw new Error('PDF splitter could not load. Please refresh the page and try again.');
                            }

                            let sourcePdf;
                            try {
                                sourcePdf = await PDFLib.PDFDocument.load(await file.arrayBuffer());
                            } catch (error) {
                                throw new Error(`Could not open ${file.name}. Please use a readable, unprotected PDF.`);
                            }
                            const sourcePageCount = sourcePdf.getPageCount();
                            if (pageCount + sourcePageCount > 15) {
                                throw new Error('Please scan at most 15 pages at a time.');
                            }
                            if (sourcePageCount <= 1) {
                                formData.append('files[]', file);
                                pageCount++;
                                continue;
                            }

                            formData.append('master_files[]', file);
                            const baseName = file.name.replace(/\.pdf$/i, '');
                            for (let pageIndex = 0; pageIndex < sourcePageCount; pageIndex++) {
                                const pagePdf = await PDFLib.PDFDocument.create();
                                const [page] = await pagePdf.copyPages(sourcePdf, [pageIndex]);
                                pagePdf.addPage(page);
                                const pageBytes = await pagePdf.save();
                                const pageFile = new File([pageBytes], `${baseName} (Page ${pageIndex + 1}).pdf`, { type: 'application/pdf' });
                                formData.append('files[]', pageFile);
                                pageCount++;
                            }
                        }

                        if (pageCount > 15 || pageCount + formData.getAll('master_files[]').length > 20) {
                            throw new Error('Please scan fewer files or pages at a time.');
                        }

                        this.scanProgress = 40;
                        this.scanMessage = `Gemini 2.5 Flash reading all pages, classifying slots & extracting candidate data...`;

                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        const response = await fetch('{{ route("candidates.smart-dossier-scan") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: formData,
                        });

                        clearInterval(progressInterval);
                        this.scanProgress = 90;
                        this.scanMessage = `Filing documents into dossier slots...`;

                        const data = await response.json();

                        if (data.success && data.documents && data.documents.length > 0) {
                            this.dossierDocs = data.documents;
                            this.sessionToken = data.session_token;
                            this.scannerState = 'success';
                            this.scanProgress = 100;
                            this.scanMessage = data.documents.some(doc => doc.needs_review)
                                ? `Separated ${data.documents.length} files. Review the highlighted filing slots before saving.`
                                : `Successfully analyzed & separated ${data.documents.length} documents! Details auto-filled.`;

                            const passportDoc = data.documents.find(d => d.document_type_code === 'passport');
                            if (passportDoc) {
                                this.hasUploadedDocument = true;
                                this.uploadedFileName = passportDoc.original_name;
                            }

                            if (data.candidate_fields && Object.keys(data.candidate_fields).length > 0) {
                                this.extractedFields = data.candidate_fields;
                                this.applyExtractedFields(data.candidate_fields);
                            }
                        } else {
                            this.scannerState = 'error';
                            this.scanProgress = 100;
                            this.scanMessage = data.error || (data.message ? data.message : 'Could not analyze uploaded documents. Please try again.');
                        }
                    } catch (err) {
                        clearInterval(progressInterval);
                        console.error('Dossier Scan Error:', err);
                        this.scannerState = 'error';
                        this.scanProgress = 100;
                        this.scanMessage = err.message || 'Network or timeout error during dossier scanning. Please check your connection and try again.';
                    }
                },

                removeDossierDoc(idx) {
                    this.dossierDocs.splice(idx, 1);
                },

                prepareFormSubmission(event) {
                    const jsonInput = document.getElementById('dossier_documents_json');
                    if (jsonInput && this.dossierDocs) {
                        jsonInput.value = JSON.stringify(this.dossierDocs);
                    }
                    const tokenInput = document.getElementById('dossier_session_token');
                    if (tokenInput && this.sessionToken) {
                        tokenInput.value = this.sessionToken;
                    }
                },

                // --- Legacy single image upload fallback ---
                handlePassportUpload(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.processDossierFiles([file]);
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

                /**
                 * Server-side OCR via Google Cloud Vision API.
                 * Sends the passport image to the Laravel backend which
                 * calls Google Vision, parses MRZ with check digit validation,
                 * and returns structured fields.
                 */
                async runOCR(file) {
                    this.scannerState = 'scanning';
                    this.scanProgress = 15;
                    this.scanMessage = 'Uploading passport photo for AI Vision analysis...';
                    this.autoFilledFields = [];
                    this.extractedFields = {};
                    this.ocrRawText = '';

                    try {
                        const formData = new FormData();
                        formData.append('passport_image', file);

                        this.scanProgress = 40;
                        this.scanMessage = 'AI Vision analyzing document structure & MRZ...';

                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        const response = await fetch('{{ route("candidates.passport-ocr") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: formData,
                        });

                        this.scanProgress = 80;
                        this.scanMessage = 'Validating extracted data and check digits...';

                        const data = await response.json();

                        if (data.raw_text) {
                            this.ocrRawText = data.raw_text;
                        }

                        if (data.success && data.fields && Object.keys(data.fields).length >= 2) {
                            this.extractedFields = data.fields;
                            this.scannerState = 'success';
                            this.scanProgress = 100;
                            const engine = data.engine || 'AI Vision';
                            this.scanMessage = `Successfully extracted ${Object.keys(data.fields).length} fields! (${engine})`;
                            this.applyExtractedFields(data.fields);
                        } else {
                            this.scannerState = 'error';
                            this.scanProgress = 100;
                            this.scanMessage = data.error || 'Could not extract passport data. Try the "Type / Paste MRZ" tab for instant manual auto-fill.';
                        }
                    } catch (err) {
                        console.error('Passport OCR Error:', err);
                        this.scannerState = 'error';
                        this.scanProgress = 100;
                        this.scanMessage = 'Network error during OCR. Please check your connection and try again.';
                    }
                },

                // --- Client-side MRZ helpers (used by the manual "Type / Paste MRZ" tab) ---
                correctOCRErrors(line) {
                    let fixed = (line || '').replace(/\s+/g, '').toUpperCase();
                    fixed = fixed.replace(/[«»‹›]/g, '<')
                                 .replace(/[(){}\[\]]/g, '<')
                                 .replace(/[/\\|—–_\-~.,;:]/g, '<');
                    return fixed.replace(/[^A-Z0-9<]/g, '');
                },

                sanitizeDigits(str) {
                    if (!str) return '';
                    const map = { 'O':'0','D':'0','I':'1','L':'1','Z':'2','S':'5','G':'6','B':'8' };
                    return str.toUpperCase().split('').map(c => map[c] || c).join('').replace(/\D/g, '');
                },

                parseMRZLines(line1, line2) {
                    if (!line1 || !line2) return null;
                    line1 = this.correctOCRErrors(line1);
                    line2 = this.correctOCRErrors(line2);

                    if (line1.length < 44) line1 += '<'.repeat(44 - line1.length);
                    if (line2.length < 44) line2 += '<'.repeat(44 - line2.length);
                    line1 = line1.substring(0, 44);
                    line2 = line2.substring(0, 44);

                    const result = {};

                    // LINE 1: Name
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
                            if (surname.length >= 2) result.last_name = this.titleCase(surname);

                            if (parts.length >= 2) {
                                const givenParts = parts[1].replace(/</g, ' ').trim().split(/\s+/).filter(t => t.length >= 2);
                                if (givenParts.length > 0) {
                                    result.first_name = this.titleCase(givenParts[0]);
                                    if (givenParts.length > 1) result.middle_name = this.titleCase(givenParts.slice(1).join(' '));
                                }
                            }
                        }
                    }

                    // LINE 2: Passport number, DOB, sex, expiry
                    if (line2.length >= 25) {
                        let rawPP = line2.substring(0, 9).replace(/</g, '');
                        if (/^P[A-Z]/i.test(rawPP)) {
                            rawPP = rawPP.substring(0, 2).toUpperCase() + this.sanitizeDigits(rawPP.substring(2));
                        } else {
                            rawPP = this.sanitizeDigits(rawPP);
                        }
                        if (rawPP.length >= 6) result.passport_number = rawPP;

                        if (line2.length >= 19) {
                            const rawDob = this.sanitizeDigits(line2.substring(13, 19));
                            if (rawDob.length === 6) {
                                const yy = parseInt(rawDob.substring(0, 2), 10);
                                const mm = rawDob.substring(2, 4), dd = rawDob.substring(4, 6);
                                const fullYear = yy > 40 ? (1900 + yy) : (2000 + yy);
                                const mInt = parseInt(mm, 10), dInt = parseInt(dd, 10);
                                if (mInt >= 1 && mInt <= 12 && dInt >= 1 && dInt <= 31) {
                                    result.date_of_birth = `${fullYear}-${mm}-${dd}`;
                                }
                            }
                        }

                        if (line2.length >= 21) {
                            const sexChar = line2.charAt(20);
                            if ('M1L'.includes(sexChar)) result.gender = 'male';
                            else if ('FEP'.includes(sexChar)) result.gender = 'female';
                        }

                        if (line2.length >= 27) {
                            const rawExp = this.sanitizeDigits(line2.substring(21, 27));
                            if (rawExp.length === 6) {
                                const yy = parseInt(rawExp.substring(0, 2), 10);
                                const mm = rawExp.substring(2, 4), dd = rawExp.substring(4, 6);
                                const fullYear = 2000 + yy;
                                const mInt = parseInt(mm, 10), dInt = parseInt(dd, 10);
                                if (mInt >= 1 && mInt <= 12 && dInt >= 1 && dInt <= 31) {
                                    result.passport_expiry_date = `${fullYear}-${mm}-${dd}`;
                                    result.passport_issue_date = `${fullYear - 10}-${mm}-${String(Math.min(31, dInt + 1)).padStart(2, '0')}`;
                                }
                            }
                        }
                    }

                    return Object.keys(result).length >= 2 ? result : null;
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
                        province: 'province',
                        address: 'address',
                        medical_status: 'medical_status',
                        experience_details: 'experience_details',
                    };

                    // Auto-fill experience details from trade title if not already present
                    if (toApply.trade_title && !toApply.experience_details) {
                        toApply.experience_details = 'Specialization / Trade: ' + toApply.trade_title;
                    }

                    // Auto-match trade job in currently selected recruitment lot if matching
                    if (toApply.trade_title && this.filteredJobs && this.filteredJobs.length > 0 && !this.selectedJobId) {
                        const tradeLower = toApply.trade_title.toLowerCase();
                        const matchedJob = this.filteredJobs.find(j =>
                            j.job_title.toLowerCase().includes(tradeLower) || tradeLower.includes(j.job_title.toLowerCase())
                        );
                        if (matchedJob) {
                            this.selectedJobId = String(matchedJob.id);
                        }
                    }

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
                    this.dragOver = false;
                    this.dossierDocs = [];
                    this.sessionToken = '';
                    this.passportPreview = null;
                    this.extractedFields = {};
                    this.autoFilledFields = [];
                    this.ocrRawText = '';
                    this.showRawText = false;
                    this.mrzLine1 = '';
                    this.mrzLine2 = '';
                    this.mrzPasteBox = '';
                    this.docRawText = '';
                    const fileInput = document.getElementById('dossier-scan-input');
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
