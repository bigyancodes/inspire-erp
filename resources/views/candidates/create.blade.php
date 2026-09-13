<x-layouts.app title="Register Candidate — Overseas Recruitment">
    {{-- Tesseract.js CDN for client-side passport OCR --}}
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>

    <div class="space-y-6 max-w-5xl mx-auto"
        x-data="{
            demands: {{ Js::from($demands) }},
            selectedDemandId: '{{ old('demand_id', '') }}',
            selectedJobId: '{{ old('demand_job_id', '') }}',
            passport: '{{ old('passport_number', '') }}',
            duplicateFound: false,
            duplicateData: null,
            checkingPassport: false,

            // Passport scanner state
            scannerState: 'idle', // idle | scanning | success | error
            scanProgress: 0,
            scanMessage: '',
            passportPreview: null,
            extractedFields: {},
            autoFilledFields: [],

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

            handlePassportUpload(event) {
                const file = event.target.files[0];
                if (!file) return;
                if (!file.type.startsWith('image/')) {
                    this.scannerState = 'error';
                    this.scanMessage = 'Please upload an image file (JPG, PNG) of the passport bio page.';
                    return;
                }
                // Show preview
                const reader = new FileReader();
                reader.onload = (e) => { this.passportPreview = e.target.result; };
                reader.readAsDataURL(file);

                this.runOCR(file);
            },

            async runOCR(file) {
                this.scannerState = 'scanning';
                this.scanProgress = 0;
                this.scanMessage = 'Initializing passport scanner...';
                this.autoFilledFields = [];

                try {
                    const result = await Tesseract.recognize(file, 'eng', {
                        logger: (m) => {
                            if (m.status === 'recognizing text') {
                                this.scanProgress = Math.round(m.progress * 100);
                                this.scanMessage = `Scanning passport... ${this.scanProgress}%`;
                            } else if (m.status === 'loading language traineddata') {
                                this.scanMessage = 'Loading OCR language model...';
                            }
                        }
                    });

                    const text = result.data.text;
                    const parsed = this.parseMRZ(text);

                    if (parsed) {
                        this.extractedFields = parsed;
                        this.applyExtractedFields(parsed);
                        this.scannerState = 'success';
                        this.scanMessage = `Extracted ${this.autoFilledFields.length} fields from passport MRZ.`;
                    } else {
                        // Fallback: try to extract from full text
                        const fallback = this.parseFullText(text);
                        if (fallback && Object.keys(fallback).length > 0) {
                            this.extractedFields = fallback;
                            this.applyExtractedFields(fallback);
                            this.scannerState = 'success';
                            this.scanMessage = `Extracted ${this.autoFilledFields.length} fields from passport text.`;
                        } else {
                            this.scannerState = 'error';
                            this.scanMessage = 'Could not detect MRZ lines. Please upload a clearer photo of the passport bio page, or enter details manually.';
                        }
                    }
                } catch (err) {
                    console.error('OCR Error:', err);
                    this.scannerState = 'error';
                    this.scanMessage = 'OCR processing failed. Please try a different image or enter details manually.';
                }
            },

            parseMRZ(text) {
                // Find MRZ lines (typically 2 lines of 44 chars for passport TD3 format)
                const lines = text.split(/\n/).map(l => l.replace(/\s/g, '').toUpperCase());
                let mrzLines = [];

                for (const line of lines) {
                    // MRZ lines contain mostly uppercase letters, digits, and < characters
                    const cleaned = line.replace(/[^A-Z0-9<]/g, '');
                    if (cleaned.length >= 40 && (cleaned.includes('<') || cleaned.startsWith('P'))) {
                        mrzLines.push(cleaned);
                    }
                }

                if (mrzLines.length < 2) return null;

                // Take the last two valid MRZ lines
                const line1 = mrzLines[mrzLines.length - 2];
                const line2 = mrzLines[mrzLines.length - 1];

                const result = {};

                // Line 1: P<ISSUING_STATE<SURNAME<<GIVEN_NAMES<<<...
                if (line1.startsWith('P')) {
                    const nameSection = line1.substring(5); // skip P<XXX
                    const nameParts = nameSection.split('<<');
                    if (nameParts.length >= 2) {
                        result.last_name = this.titleCase(nameParts[0].replace(/</g, ' ').trim());
                        const givenRaw = nameParts[1].replace(/</g, ' ').trim();
                        const givenParts = givenRaw.split(/\s+/).filter(Boolean);
                        if (givenParts.length > 0) result.first_name = this.titleCase(givenParts[0]);
                        if (givenParts.length > 1) result.middle_name = this.titleCase(givenParts.slice(1).join(' '));
                    }
                }

                // Line 2: PASSPORT_NO + CHECK + NATIONALITY + DOB + CHECK + GENDER + EXPIRY + CHECK + ...
                if (line2.length >= 28) {
                    const passportNo = line2.substring(0, 9).replace(/</g, '').trim();
                    if (passportNo.length >= 5) result.passport_number = passportNo;

                    const dob = line2.substring(13, 19);
                    if (/^\d{6}$/.test(dob)) {
                        let year = parseInt(dob.substring(0, 2));
                        year = year > 50 ? 1900 + year : 2000 + year;
                        const month = dob.substring(2, 4);
                        const day = dob.substring(4, 6);
                        result.date_of_birth = `${year}-${month}-${day}`;
                    }

                    const genderChar = line2.charAt(20);
                    if (genderChar === 'M') result.gender = 'male';
                    else if (genderChar === 'F') result.gender = 'female';

                    const expiry = line2.substring(21, 27);
                    if (/^\d{6}$/.test(expiry)) {
                        let year = parseInt(expiry.substring(0, 2));
                        year = year > 50 ? 1900 + year : 2000 + year;
                        const month = expiry.substring(2, 4);
                        const day = expiry.substring(4, 6);
                        result.passport_expiry_date = `${year}-${month}-${day}`;
                    }
                }

                return Object.keys(result).length >= 2 ? result : null;
            },

            parseFullText(text) {
                const result = {};
                const upper = text.toUpperCase();

                // Try to find passport number patterns (e.g. PA1234567, 12345678)
                const passportMatch = upper.match(/\b([A-Z]{1,2}\d{6,8})\b/);
                if (passportMatch) result.passport_number = passportMatch[1];

                // Try to find dates in various formats
                const dateMatches = text.match(/\b(\d{2}[\/\-\.]\d{2}[\/\-\.]\d{4})\b/g);
                if (dateMatches && dateMatches.length > 0) {
                    const parts = dateMatches[0].split(/[\/\-\.]/);
                    if (parts.length === 3) {
                        result.date_of_birth = `${parts[2]}-${parts[1]}-${parts[0]}`;
                    }
                }

                return Object.keys(result).length > 0 ? result : null;
            },

            titleCase(str) {
                return str.toLowerCase().replace(/\b\w/g, c => c.toUpperCase());
            },

            applyExtractedFields(fields) {
                const fieldMap = {
                    first_name: 'first_name',
                    middle_name: 'middle_name',
                    last_name: 'last_name',
                    passport_number: 'passport_number',
                    date_of_birth: 'date_of_birth',
                    gender: 'gender',
                    passport_expiry_date: 'passport_expiry_date',
                    passport_issue_date: 'passport_issue_date',
                };

                this.autoFilledFields = [];

                for (const [key, formName] of Object.entries(fieldMap)) {
                    if (fields[key]) {
                        const el = document.querySelector(`[name='${formName}']`);
                        if (el) {
                            el.value = fields[key];
                            el.dispatchEvent(new Event('input', { bubbles: true }));

                            // Visual highlight animation
                            el.style.transition = 'all 0.3s ease';
                            el.style.borderColor = '#22c55e';
                            el.style.boxShadow = '0 0 0 2px rgba(34, 197, 94, 0.2)';
                            setTimeout(() => {
                                el.style.borderColor = '';
                                el.style.boxShadow = '';
                            }, 3000);

                            this.autoFilledFields.push(key);

                            // Sync Alpine model for passport
                            if (formName === 'passport_number') {
                                this.passport = fields[key];
                                this.$nextTick(() => this.checkPassport());
                            }
                            if (formName === 'gender') {
                                el.value = fields[key];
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
                const fileInput = document.getElementById('passport-scan-input');
                if (fileInput) fileInput.value = '';
            }
        }">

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

        <!-- Smart Passport Scanner -->
        <div class="bg-gradient-to-br from-slate-900/80 via-indigo-950/30 to-slate-900/80 border border-indigo-500/30 rounded-2xl p-6 shadow-2xl shadow-indigo-500/5">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center shadow-lg shadow-indigo-500/30">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-white">Smart Passport Scanner</h2>
                        <p class="text-[11px] text-slate-400">Upload passport bio page to auto-fill registration fields via OCR</p>
                    </div>
                </div>
                <template x-if="scannerState !== 'idle'">
                    <button type="button" @click="resetScanner()" class="text-[11px] text-slate-400 hover:text-white px-3 py-1.5 rounded-lg bg-slate-800/60 hover:bg-slate-700 transition font-semibold">
                        ✕ Reset
                    </button>
                </template>
            </div>

            <!-- Upload Zone (idle state) -->
            <div x-show="scannerState === 'idle'" class="relative">
                <label for="passport-scan-input"
                    class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-indigo-500/40 rounded-2xl cursor-pointer bg-slate-950/40 hover:bg-indigo-950/20 hover:border-indigo-400/60 transition-all group">
                    <div class="flex flex-col items-center justify-center py-4">
                        <svg class="w-10 h-10 text-indigo-400/60 group-hover:text-indigo-400 transition mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <p class="text-xs font-semibold text-indigo-300 group-hover:text-indigo-200">Click to upload passport bio page</p>
                        <p class="text-[10px] text-slate-500 mt-1">Supports JPG, PNG — MRZ auto-detection</p>
                    </div>
                    <input id="passport-scan-input" type="file" accept="image/*" class="hidden" @change="handlePassportUpload($event)" />
                </label>
            </div>

            <!-- Scanning Progress -->
            <div x-show="scannerState === 'scanning'" x-cloak class="space-y-3">
                <div class="flex items-center space-x-4">
                    <template x-if="passportPreview">
                        <img :src="passportPreview" class="w-24 h-16 object-cover rounded-xl border border-slate-700 shadow-lg" alt="Passport Preview">
                    </template>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-semibold text-indigo-300" x-text="scanMessage"></span>
                            <span class="text-xs font-mono text-indigo-400" x-text="scanProgress + '%'"></span>
                        </div>
                        <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-indigo-600 to-violet-500 rounded-full transition-all duration-300 ease-out"
                                :style="'width: ' + scanProgress + '%'"></div>
                        </div>
                        <p class="text-[10px] text-slate-500 mt-1.5">Processing passport image with Tesseract OCR engine...</p>
                    </div>
                </div>
            </div>

            <!-- Success Result -->
            <div x-show="scannerState === 'success'" x-cloak class="space-y-3">
                <div class="flex items-start space-x-4">
                    <template x-if="passportPreview">
                        <img :src="passportPreview" class="w-28 h-20 object-cover rounded-xl border border-emerald-500/40 shadow-lg shadow-emerald-500/10" alt="Passport">
                    </template>
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <div class="w-6 h-6 rounded-full bg-emerald-500/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-emerald-300" x-text="scanMessage"></span>
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="field in autoFilledFields" :key="field">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-emerald-500/15 text-emerald-300 text-[10px] font-semibold border border-emerald-500/20">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span x-text="field.replace(/_/g, ' ')"></span>
                                </span>
                            </template>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-2">Fields auto-filled with green highlights. Review and correct if needed.</p>
                    </div>
                </div>
            </div>

            <!-- Error State -->
            <div x-show="scannerState === 'error'" x-cloak>
                <div class="flex items-start space-x-3 p-3 bg-rose-950/30 border border-rose-800/40 rounded-xl">
                    <svg class="w-5 h-5 text-rose-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-xs font-semibold text-rose-300" x-text="scanMessage"></p>
                        <p class="text-[10px] text-slate-400 mt-1">Tip: Ensure the entire passport bio page (including the bottom two MRZ lines) is visible and well-lit.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Form -->
        <form method="POST" action="{{ route('candidates.store') }}" class="space-y-6">
            @csrf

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
</x-layouts.app>
