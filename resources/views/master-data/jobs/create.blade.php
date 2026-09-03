<x-layouts.app title="Add Job Trade">
    <div class="space-y-6 max-w-3xl mx-auto">
        
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Add Job Trade / Category</h1>
                <p class="text-xs text-slate-400 mt-0.5">Register a new occupational trade code and required skill classification.</p>
            </div>
            <a href="{{ route('superuser.jobs.index') }}"
                class="inline-flex items-center text-xs text-slate-400 hover:text-slate-200 transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Job Trades
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl">
            <form method="POST" action="{{ route('superuser.jobs.store') }}" class="space-y-5">
                @csrf

                <!-- Name & Code -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Job Title / Trade <span class="text-rose-400">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Heavy Vehicle Driver, Steel Fixer, Staff Nurse"
                            class="w-full bg-slate-950/80 border {{ $errors->has('name') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-indigo-500" required>
                        @error('name')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Trade Code <span class="text-rose-400">*</span></label>
                        <input type="text" name="code" value="{{ old('code') }}" placeholder="e.g. JOB-DRV, JOB-WELD" maxlength="30"
                            class="w-full bg-slate-950/80 border uppercase font-mono {{ $errors->has('code') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-indigo-500" required>
                        @error('code')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Skill Level & Status -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Skill Level <span class="text-rose-400">*</span></label>
                        <select name="skill_level" class="w-full bg-slate-950/80 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500" required>
                            @foreach($skillLevels as $key => $label)
                                <option value="{{ $key }}" {{ old('skill_level', 'skilled') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('skill_level')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Initial Status <span class="text-rose-400">*</span></label>
                        <select name="status" class="w-full bg-slate-950/80 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Available for demand lots)</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Submit buttons -->
                <div class="pt-4 border-t border-slate-800 flex items-center justify-end space-x-3">
                    <a href="{{ route('superuser.jobs.index') }}"
                        class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                        Save Job Trade
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
