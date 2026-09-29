<x-layouts.app title="Register Overseas Employer">
    <div class="max-w-4xl mx-auto space-y-6">
        
        <!-- Breadcrumb / Header -->
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('companies.index') }}" class="hover:text-slate-200 transition">Companies</a>
                    <span>/</span>
                    <span class="text-slate-200">Register Employer</span>
                </div>
                <h1 class="text-xl font-bold text-white tracking-tight">Register Overseas Employer</h1>
                <p class="text-xs text-slate-400 mt-0.5">Add an overseas client company to associate with demand lots and candidate quotas.</p>
            </div>
            <a href="{{ route('companies.index') }}"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition">
                Back to Employers
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl">
            <form method="POST" action="{{ route('companies.store') }}" class="space-y-6">
                @csrf

                <!-- Section: Company Identity -->
                <div>
                    <h2 class="text-sm font-semibold text-white border-b border-slate-800/80 pb-2 mb-4">Company Details</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-slate-300 mb-1">
                                Company / Employer Name <span class="text-rose-400">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                placeholder="e.g. Al Habtoor Engineering LLC"
                                class="w-full bg-slate-950/70 border @error('name') border-rose-500 @else border-slate-800 @enderror rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                            @error('name')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">
                                Destination Country <span class="text-rose-400">*</span>
                            </label>
                            <select name="country_id" required
                                class="w-full bg-slate-950/70 border @error('country_id') border-rose-500 @else border-slate-800 @enderror rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                <option value="">Select Country</option>
                                @foreach($countries as $c)
                                    <option value="{{ $c->id }}" {{ old('country_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }} ({{ $c->iso_code }} - {{ $c->currency_code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">
                                Company Reference Code
                                <span class="text-slate-400 font-normal">(Leave empty for auto-generated CMP-XXXX)</span>
                            </label>
                            <input type="text" name="code" value="{{ old('code') }}"
                                placeholder="e.g. CMP-0001"
                                class="w-full bg-slate-950/70 border @error('code') border-rose-500 @else border-slate-800 @enderror rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 font-mono focus:outline-none focus:border-indigo-500">
                            @error('code')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">City / Region</label>
                            <input type="text" name="city" value="{{ old('city') }}"
                                placeholder="e.g. Dubai Marina / Riyadh"
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">Commercial Registration / License No.</label>
                            <input type="text" name="registration_number" value="{{ old('registration_number') }}"
                                placeholder="e.g. CR-1010045231"
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 font-mono focus:outline-none focus:border-indigo-500">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-slate-300 mb-1">Full Overseas Office Address</label>
                            <textarea name="address" rows="2"
                                placeholder="Street address, building name, PO Box..."
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">{{ old('address') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Section: Contact Person & Details -->
                <div>
                    <h2 class="text-sm font-semibold text-white border-b border-slate-800/80 pb-2 mb-4">Contact & Representative</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">Contact Person / HR Manager</label>
                            <input type="text" name="contact_person" value="{{ old('contact_person') }}"
                                placeholder="e.g. Eng. Tariq Al-Mansoor"
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">Contact Email</label>
                            <input type="email" name="contact_email" value="{{ old('contact_email') }}"
                                placeholder="recruitment@company.ae"
                                class="w-full bg-slate-950/70 border @error('contact_email') border-rose-500 @else border-slate-800 @enderror rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                            @error('contact_email')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">Contact Phone / WhatsApp</label>
                            <input type="text" name="contact_phone" value="{{ old('contact_phone') }}"
                                placeholder="+971 4 399 5555"
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 font-mono focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">Company Website</label>
                            <input type="url" name="website" value="{{ old('website') }}"
                                placeholder="https://www.company.com"
                                class="w-full bg-slate-950/70 border @error('website') border-rose-500 @else border-slate-800 @enderror rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                            @error('website')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section: Status & Notes -->
                <div>
                    <h2 class="text-sm font-semibold text-white border-b border-slate-800/80 pb-2 mb-4">Operations & Status</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1">
                                Operational Status <span class="text-rose-400">*</span>
                            </label>
                            <select name="status" required
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Can issue demands)</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive / Suspended</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-slate-300 mb-1">Internal Notes & Agreement Terms</label>
                            <textarea name="notes" rows="3"
                                placeholder="Service agreement terms, visa processing quotas, past deployment performance..."
                                class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-800/80">
                    <a href="{{ route('companies.index') }}"
                        class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-xs font-medium transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold shadow-lg shadow-indigo-600/20 transition">
                        Save Employer
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
