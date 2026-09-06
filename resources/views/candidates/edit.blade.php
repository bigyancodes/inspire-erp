<x-layouts.app title="Edit Candidate — {{ $candidate->full_name }}">
    <div class="space-y-6 max-w-5xl mx-auto"
        x-data="{
            demands: {{ Js::from($demands) }},
            selectedDemandId: '{{ old('demand_id', $candidate->demand_id ?? '') }}',
            selectedJobId: '{{ old('demand_job_id', $candidate->demand_job_id ?? '') }}',
            passport: '{{ old('passport_number', $candidate->passport_number) }}',
            duplicateFound: false,
            duplicateData: null,
            checkingPassport: false,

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
                    const res = await fetch(`{{ route('candidates.check-passport') }}?passport=${encodeURIComponent(cleaned)}&ignore_id={{ $candidate->id }}`);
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
            }
        }">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('candidates.show', $candidate) }}" class="inline-flex items-center text-xs font-semibold text-slate-400 hover:text-white transition mb-1">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Candidate Dossier
                </a>
                <div class="flex items-center space-x-3">
                    <h1 class="text-xl font-bold text-white tracking-tight">Edit Candidate Profile</h1>
                    <span class="px-2.5 py-0.5 rounded-lg text-xs font-mono font-bold bg-indigo-950/80 text-indigo-300 border border-indigo-700/50">
                        {{ $candidate->candidate_code }}
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Modify candidate contact credentials, passport information, or trade allocations.</p>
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
                        Another candidate with passport number <span class="font-mono font-bold text-white uppercase" x-text="passport"></span> exists in the database:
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

        <!-- Edit Form -->
        <form method="POST" action="{{ route('candidates.update', $candidate) }}" class="space-y-6">
            @csrf
            @method('PUT')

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
                        <input type="text" name="first_name" value="{{ old('first_name', $candidate->first_name) }}" required
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 @error('first_name') border-rose-500 @enderror">
                        @error('first_name') <p class="text-[10px] text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Middle Name</label>
                        <input type="text" name="middle_name" value="{{ old('middle_name', $candidate->middle_name) }}"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Last Name <span class="text-rose-400">*</span></label>
                        <input type="text" name="last_name" value="{{ old('last_name', $candidate->last_name) }}" required
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 @error('last_name') border-rose-500 @enderror">
                        @error('last_name') <p class="text-[10px] text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Gender <span class="text-rose-400">*</span></label>
                        <select name="gender" required
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                            <option value="male" {{ old('gender', $candidate->gender) === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $candidate->gender) === 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender', $candidate->gender) === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $candidate->date_of_birth?->format('Y-m-d')) }}"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Primary Phone <span class="text-rose-400">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone', $candidate->phone) }}" required
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 @error('phone') border-rose-500 @enderror">
                        @error('phone') <p class="text-[10px] text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Alternate Phone</label>
                        <input type="text" name="alt_phone" value="{{ old('alt_phone', $candidate->alt_phone) }}"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $candidate->email) }}"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Permanent District</label>
                        <input type="text" name="district" value="{{ old('district', $candidate->district) }}"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Province</label>
                        <input type="text" name="province" value="{{ old('province', $candidate->province) }}"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Full Postal / Local Address</label>
                        <input type="text" name="address" value="{{ old('address', $candidate->address) }}"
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
                                class="w-full uppercase font-mono bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('passport_number') border-rose-500 @enderror">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <template x-if="duplicateFound">
                                    <span class="text-rose-400 text-xs font-bold">⚠️ DUPLICATE</span>
                                </template>
                            </div>
                        </div>
                        @error('passport_number') <p class="text-[10px] text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Issue Date</label>
                        <input type="date" name="passport_issue_date" value="{{ old('passport_issue_date', $candidate->passport_issue_date?->format('Y-m-d')) }}"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Expiry Date</label>
                        <input type="date" name="passport_expiry_date" value="{{ old('passport_expiry_date', $candidate->passport_expiry_date?->format('Y-m-d')) }}"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Place of Issue</label>
                        <input type="text" name="passport_issue_place" value="{{ old('passport_issue_place', $candidate->passport_issue_place) }}"
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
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
                            <option value="fresher" {{ old('experience_type', $candidate->experience_type) === 'fresher' ? 'selected' : '' }}>Fresher (First time overseas)</option>
                            <option value="returnee" {{ old('experience_type', $candidate->experience_type) === 'returnee' ? 'selected' : '' }}>Returnee / Experienced Overseas</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Medical Assessment Status <span class="text-rose-400">*</span></label>
                        <select name="medical_status" required
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                            <option value="pending" {{ old('medical_status', $candidate->medical_status) === 'pending' ? 'selected' : '' }}>Pending Medical Check</option>
                            <option value="fit" {{ old('medical_status', $candidate->medical_status) === 'fit' ? 'selected' : '' }}>Medically Fit (GAMCA / GCC Approved)</option>
                            <option value="unfit" {{ old('medical_status', $candidate->medical_status) === 'unfit' ? 'selected' : '' }}>Unfit</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Experience Details / Skills / Training</label>
                    <textarea name="experience_details" rows="2"
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">{{ old('experience_details', $candidate->experience_details) }}</textarea>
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
                                <option value="{{ $pro->id }}" {{ old('pro_id', $candidate->pro_id) == $pro->id ? 'selected' : '' }}>
                                    {{ $pro->name }} ({{ $pro->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Lifecycle Stage Status <span class="text-rose-400">*</span></label>
                        <select name="status" required
                            class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500">
                            @foreach(\App\Models\Candidate::STATUSES as $val => $label)
                                <option value="{{ $val }}" {{ old('status', $candidate->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Internal Notes & Remarks</label>
                    <textarea name="notes" rows="3"
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500">{{ old('notes', $candidate->notes) }}</textarea>
                </div>
            </div>

            <!-- Submit Button Bar -->
            <div class="flex items-center justify-end space-x-3 pt-2">
                <a href="{{ route('candidates.show', $candidate) }}"
                    class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 transition">
                    Cancel
                </a>
                <button type="submit"
                    class="px-6 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Update Candidate Profile</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
