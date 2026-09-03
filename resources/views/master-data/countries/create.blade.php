<x-layouts.app title="Add Destination Country">
    <div class="space-y-6 max-w-3xl mx-auto">
        
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Add Destination Country</h1>
                <p class="text-xs text-slate-400 mt-0.5">Register a new overseas destination for labour demands and candidates.</p>
            </div>
            <a href="{{ route('superuser.countries.index') }}"
                class="inline-flex items-center text-xs text-slate-400 hover:text-slate-200 transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Countries
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl">
            <form method="POST" action="{{ route('superuser.countries.store') }}" class="space-y-5">
                @csrf

                <!-- Name & ISO -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Country Name <span class="text-rose-400">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Saudi Arabia, Malaysia, Romania"
                            class="w-full bg-slate-950/80 border {{ $errors->has('name') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-indigo-500" required>
                        @error('name')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">ISO Code (2-3 Chars) <span class="text-rose-400">*</span></label>
                        <input type="text" name="iso_code" value="{{ old('iso_code') }}" placeholder="e.g. SA, MYS, QA" maxlength="3"
                            class="w-full bg-slate-950/80 border uppercase font-mono {{ $errors->has('iso_code') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-indigo-500" required>
                        @error('iso_code')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Dial Code & Currencies -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Dial Code</label>
                        <input type="text" name="dial_code" value="{{ old('dial_code') }}" placeholder="e.g. +966, +60"
                            class="w-full bg-slate-950/80 border font-mono {{ $errors->has('dial_code') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-indigo-500">
                        @error('dial_code')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Currency Code <span class="text-rose-400">*</span></label>
                        <input type="text" name="currency_code" value="{{ old('currency_code') }}" placeholder="e.g. SAR, MYR, AED" maxlength="5"
                            class="w-full bg-slate-950/80 border uppercase font-mono {{ $errors->has('currency_code') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-indigo-500" required>
                        @error('currency_code')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Currency Symbol</label>
                        <input type="text" name="currency_symbol" value="{{ old('currency_symbol') }}" placeholder="e.g. SAR, RM, €" maxlength="10"
                            class="w-full bg-slate-950/80 border font-mono {{ $errors->has('currency_symbol') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-indigo-500">
                        @error('currency_symbol')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Initial Status <span class="text-rose-400">*</span></label>
                    <select name="status" class="w-full bg-slate-950/80 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Available for demand quotas)</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Submit buttons -->
                <div class="pt-4 border-t border-slate-800 flex items-center justify-end space-x-3">
                    <a href="{{ route('superuser.countries.index') }}"
                        class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                        Save Destination Country
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
