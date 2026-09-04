<x-layouts.app title="Edit Demand Lot — {{ $demand->lot_number }}">
    <div class="max-w-5xl mx-auto space-y-6">
        
        <!-- Breadcrumb / Header -->
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('demands.index') }}" class="hover:text-slate-200 transition">Demands</a>
                    <span>/</span>
                    <a href="{{ route('demands.show', $demand) }}" class="hover:text-slate-200 transition">Lot #{{ $demand->lot_number }}</a>
                    <span>/</span>
                    <span class="text-slate-200">Edit</span>
                </div>
                <h1 class="text-xl font-bold text-white tracking-tight">Edit Demand: Lot #{{ $demand->lot_number }}</h1>
                <p class="text-xs text-slate-400 mt-0.5">Update project title, validity dates, trade quotas, and basic salaries.</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('demands.show', $demand) }}"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition">
                    View Dossier
                </a>
                <a href="{{ route('demands.index') }}"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition">
                    Back to Demands
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl">
            <form method="POST" action="{{ route('demands.update', $demand) }}" id="demandForm" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Section: Employer & Pre-Approval Lot Info -->
                <div>
                    <h2 class="text-sm font-semibold text-white border-b border-slate-800/80 pb-2 mb-4">Demand & Pre-Approval Information</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        
                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">
                                Overseas Employer <span class="text-rose-400">*</span>
                            </label>
                            <select name="company_id" id="companySelect" required
                                class="w-full bg-slate-950/70 border @error('company_id') border-rose-500 @else border-slate-800 @enderror rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                @foreach($companies as $c)
                                    <option value="{{ $c->id }}" 
                                        data-country="{{ $c->country_id }}"
                                        data-currency="{{ $c->country?->currency_code }}"
                                        {{ old('company_id', $demand->company_id) == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }} ({{ $c->country?->name }})
                                    </option>
                                @endforeach
                            </select>
                            @error('company_id')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">
                                Government Lot Number <span class="text-rose-400">*</span>
                            </label>
                            <input type="text" name="lot_number" value="{{ old('lot_number', $demand->lot_number) }}" required
                                class="w-full bg-slate-950/70 border @error('lot_number') border-rose-500 @else border-slate-800 @enderror rounded-xl px-3.5 py-2 text-xs text-slate-200 font-mono font-bold focus:outline-none focus:border-indigo-500">
                            @error('lot_number')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">
                                Demand Ref Code <span class="text-rose-400">*</span>
                            </label>
                            <input type="text" name="demand_code" value="{{ old('demand_code', $demand->demand_code) }}" required
                                class="w-full bg-slate-950/70 border @error('demand_code') border-rose-500 @else border-slate-800 @enderror rounded-xl px-3.5 py-2 text-xs text-slate-200 font-mono focus:outline-none focus:border-indigo-500">
                            @error('demand_code')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-slate-300 mb-1">
                                Project / Recruitment Title <span class="text-rose-400">*</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title', $demand->title) }}" required
                                class="w-full bg-slate-950/70 border @error('title') border-rose-500 @else border-slate-800 @enderror rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                            @error('title')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">
                                Destination Country <span class="text-rose-400">*</span>
                            </label>
                            <select name="country_id" id="countrySelect" required
                                class="w-full bg-slate-950/70 border @error('country_id') border-rose-500 @else border-slate-800 @enderror rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" data-currency="{{ $country->currency_code }}" {{ old('country_id', $demand->country_id) == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }} ({{ $country->iso_code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">
                                Salary Currency <span class="text-rose-400">*</span>
                            </label>
                            <input type="text" name="currency" id="currencyInput" value="{{ old('currency', $demand->currency) }}" required
                                class="w-full bg-slate-950/70 border @error('currency') border-rose-500 @else border-slate-800 @enderror rounded-xl px-3.5 py-2 text-xs text-slate-200 font-mono uppercase focus:outline-none focus:border-indigo-500">
                            @error('currency')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">Pre-Approval Date</label>
                            <input type="date" name="approval_date" value="{{ old('approval_date', $demand->approval_date?->format('Y-m-d')) }}"
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">Lot Expiry Date</label>
                            <input type="date" name="expiry_date" value="{{ old('expiry_date', $demand->expiry_date?->format('Y-m-d')) }}"
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">Status <span class="text-rose-400">*</span></label>
                            <select name="status" required
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                <option value="active" {{ old('status', $demand->status) === 'active' ? 'selected' : '' }}>Active (Recruiting)</option>
                                <option value="completed" {{ old('status', $demand->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="expired" {{ old('status', $demand->status) === 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="cancelled" {{ old('status', $demand->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-slate-300 mb-1">Special Requirements & Terms</label>
                            <textarea name="notes" rows="2"
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">{{ old('notes', $demand->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Section: Dynamic Trade Quotas & Job Specifications -->
                <div class="space-y-3 pt-2">
                    <div class="flex items-center justify-between border-b border-slate-800/80 pb-2">
                        <div>
                            <h2 class="text-sm font-semibold text-white">Trade Vacancies & Quota Allocations</h2>
                            <p class="text-[11px] text-slate-400">Specify job titles, quotas, basic salaries, and amenities for each trade in this lot.</p>
                        </div>
                        <button type="button" id="addRowBtn"
                            class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-semibold bg-indigo-600/20 text-indigo-300 hover:bg-indigo-600/30 border border-indigo-500/30 transition">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Add Trade Position
                        </button>
                    </div>

                    @error('jobs')
                        <p class="text-xs text-rose-400 font-medium">{{ $message }}</p>
                    @enderror

                    <div class="space-y-3" id="jobsContainer">
                        @foreach($demand->demandJobs as $index => $dj)
                            <div class="job-row bg-slate-950/40 border border-slate-800/80 rounded-xl p-4 relative transition hover:border-slate-700">
                                @if($index > 0)
                                    <button type="button" class="remove-btn absolute top-3 right-3 text-slate-500 hover:text-rose-400 p-1 text-xs">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                @endif
                                <div class="grid grid-cols-1 sm:grid-cols-6 gap-3">
                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-medium text-slate-300 mb-1">
                                            Trade Category <span class="text-rose-400">*</span>
                                        </label>
                                        <select name="jobs[{{ $index }}][job_category_id]" required
                                            class="w-full bg-slate-900 border border-slate-800 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" {{ $dj->job_category_id == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-medium text-slate-300 mb-1">
                                            Job Title / Designation <span class="text-rose-400">*</span>
                                        </label>
                                        <input type="text" name="jobs[{{ $index }}][job_title]" value="{{ $dj->job_title }}" required
                                            class="w-full bg-slate-900 border border-slate-800 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-medium text-slate-300 mb-1">
                                            Quota <span class="text-rose-400">*</span>
                                        </label>
                                        <input type="number" name="jobs[{{ $index }}][quota]" min="1" value="{{ $dj->quota }}" required
                                            class="w-full bg-slate-900 border border-slate-800 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 font-mono focus:outline-none focus:border-indigo-500">
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-medium text-slate-300 mb-1">Gender</label>
                                        <select name="jobs[{{ $index }}][gender]"
                                            class="w-full bg-slate-900 border border-slate-800 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                            <option value="any" {{ $dj->gender === 'any' ? 'selected' : '' }}>Any</option>
                                            <option value="male" {{ $dj->gender === 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ $dj->gender === 'female' ? 'selected' : '' }}>Female</option>
                                        </select>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-medium text-slate-300 mb-1">
                                            Basic Monthly Salary <span class="text-rose-400">*</span>
                                        </label>
                                        <input type="number" step="0.01" min="0" name="jobs[{{ $index }}][basic_salary]" value="{{ $dj->basic_salary }}" required
                                            class="w-full bg-slate-900 border border-slate-800 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 font-mono focus:outline-none focus:border-indigo-500">
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-medium text-slate-300 mb-1">Contract (Yrs)</label>
                                        <input type="number" name="jobs[{{ $index }}][contract_years]" min="1" max="10" value="{{ $dj->contract_years }}"
                                            class="w-full bg-slate-900 border border-slate-800 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 font-mono focus:outline-none focus:border-indigo-500">
                                    </div>

                                    <div class="sm:col-span-3 flex items-center space-x-4 pt-4">
                                        <label class="inline-flex items-center text-xs text-slate-300 cursor-pointer">
                                            <input type="checkbox" name="jobs[{{ $index }}][food_provided]" value="1" {{ $dj->food_provided ? 'checked' : '' }} class="rounded border-slate-700 bg-slate-800 text-indigo-600 focus:ring-0">
                                            <span class="ml-1.5">Food Provided</span>
                                        </label>
                                        <label class="inline-flex items-center text-xs text-slate-300 cursor-pointer">
                                            <input type="checkbox" name="jobs[{{ $index }}][accommodation_provided]" value="1" {{ $dj->accommodation_provided ? 'checked' : '' }} class="rounded border-slate-700 bg-slate-800 text-indigo-600 focus:ring-0">
                                            <span class="ml-1.5">Accommodation</span>
                                        </label>
                                        <label class="inline-flex items-center text-xs text-slate-300 cursor-pointer">
                                            <input type="checkbox" name="jobs[{{ $index }}][transport_provided]" value="1" {{ $dj->transport_provided ? 'checked' : '' }} class="rounded border-slate-700 bg-slate-800 text-indigo-600 focus:ring-0">
                                            <span class="ml-1.5">Transport</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-800/80">
                    <a href="{{ route('demands.show', $demand) }}"
                        class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-xs font-medium transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold shadow-lg shadow-indigo-600/20 transition">
                        Update Demand & Quotas
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Dynamic JavaScript for Adding / Removing Job Rows -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const jobsContainer = document.getElementById('jobsContainer');
            const addRowBtn = document.getElementById('addRowBtn');
            let rowIndex = {{ $demand->demandJobs->count() }};

            const categoryOptions = `
                <option value="">Select Category</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            `;

            // Existing remove buttons
            document.querySelectorAll('.remove-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.currentTarget.closest('.job-row').remove();
                });
            });

            // Dynamic Row Addition
            addRowBtn.addEventListener('click', () => {
                const rowDiv = document.createElement('div');
                rowDiv.className = 'job-row bg-slate-950/40 border border-slate-800/80 rounded-xl p-4 relative transition hover:border-slate-700';
                rowDiv.innerHTML = `
                    <button type="button" class="remove-btn absolute top-3 right-3 text-slate-500 hover:text-rose-400 p-1 text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <div class="grid grid-cols-1 sm:grid-cols-6 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-medium text-slate-300 mb-1">
                                Trade Category <span class="text-rose-400">*</span>
                            </label>
                            <select name="jobs[${rowIndex}][job_category_id]" required
                                class="w-full bg-slate-900 border border-slate-800 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                ${categoryOptions}
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-medium text-slate-300 mb-1">
                                Job Title / Designation <span class="text-rose-400">*</span>
                            </label>
                            <input type="text" name="jobs[${rowIndex}][job_title]" required
                                placeholder="e.g. Scaffolder / Electrician"
                                class="w-full bg-slate-900 border border-slate-800 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-slate-300 mb-1">
                                Quota <span class="text-rose-400">*</span>
                            </label>
                            <input type="number" name="jobs[${rowIndex}][quota]" min="1" value="5" required
                                class="w-full bg-slate-900 border border-slate-800 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 font-mono focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-slate-300 mb-1">Gender</label>
                            <select name="jobs[${rowIndex}][gender]"
                                class="w-full bg-slate-900 border border-slate-800 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                <option value="any">Any</option>
                                <option value="male" selected>Male</option>
                                <option value="female">Female</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-medium text-slate-300 mb-1">
                                Basic Monthly Salary <span class="text-rose-400">*</span>
                            </label>
                            <input type="number" step="0.01" min="0" name="jobs[${rowIndex}][basic_salary]" value="1200" required
                                class="w-full bg-slate-900 border border-slate-800 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 font-mono focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-slate-300 mb-1">Contract (Yrs)</label>
                            <input type="number" name="jobs[${rowIndex}][contract_years]" min="1" max="10" value="2"
                                class="w-full bg-slate-900 border border-slate-800 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 font-mono focus:outline-none focus:border-indigo-500">
                        </div>
                        <div class="sm:col-span-3 flex items-center space-x-4 pt-4">
                            <label class="inline-flex items-center text-xs text-slate-300 cursor-pointer">
                                <input type="checkbox" name="jobs[${rowIndex}][food_provided]" value="1" checked class="rounded border-slate-700 bg-slate-800 text-indigo-600 focus:ring-0">
                                <span class="ml-1.5">Food Provided</span>
                            </label>
                            <label class="inline-flex items-center text-xs text-slate-300 cursor-pointer">
                                <input type="checkbox" name="jobs[${rowIndex}][accommodation_provided]" value="1" checked class="rounded border-slate-700 bg-slate-800 text-indigo-600 focus:ring-0">
                                <span class="ml-1.5">Accommodation</span>
                            </label>
                            <label class="inline-flex items-center text-xs text-slate-300 cursor-pointer">
                                <input type="checkbox" name="jobs[${rowIndex}][transport_provided]" value="1" checked class="rounded border-slate-700 bg-slate-800 text-indigo-600 focus:ring-0">
                                <span class="ml-1.5">Transport</span>
                            </label>
                        </div>
                    </div>
                `;

                rowDiv.querySelector('.remove-btn').addEventListener('click', () => {
                    rowDiv.remove();
                });

                jobsContainer.appendChild(rowDiv);
                rowIndex++;
            });
        });
    </script>
</x-layouts.app>
