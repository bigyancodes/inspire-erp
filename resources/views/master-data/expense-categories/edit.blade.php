<x-layouts.app title="Edit Expense Category — {{ $expenseCategory->name }}">
    <div class="space-y-6 max-w-3xl mx-auto">
        
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Edit Expense Category</h1>
                <p class="text-xs text-slate-400 mt-0.5">Modify ledger head {{ $expenseCategory->name }} ({{ $expenseCategory->code }}).</p>
            </div>
            <a href="{{ route('superuser.expense-categories.index') }}"
                class="inline-flex items-center text-xs text-slate-400 hover:text-slate-200 transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Expense Categories
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl">
            <form method="POST" action="{{ route('superuser.expense-categories.update', $expenseCategory) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Name & Code -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Category Title <span class="text-rose-400">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $expenseCategory->name) }}"
                            class="w-full bg-slate-950/80 border {{ $errors->has('name') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500" required>
                        @error('name')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Ledger Code <span class="text-rose-400">*</span></label>
                        <input type="text" name="code" value="{{ old('code', $expenseCategory->code) }}" maxlength="50"
                            class="w-full bg-slate-950/80 border font-mono {{ $errors->has('code') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500" required>
                        @error('code')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Applicable To & Status -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Cost Applicable To <span class="text-rose-400">*</span></label>
                        <select name="applicable_to" class="w-full bg-slate-950/80 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500" required>
                            @foreach($applicableOptions as $key => $label)
                                <option value="{{ $key }}" {{ old('applicable_to', $expenseCategory->applicable_to) === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('applicable_to')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Status <span class="text-rose-400">*</span></label>
                        <select name="status" class="w-full bg-slate-950/80 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                            <option value="active" {{ old('status', $expenseCategory->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $expenseCategory->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Submit buttons -->
                <div class="pt-4 border-t border-slate-800 flex items-center justify-end space-x-3">
                    <a href="{{ route('superuser.expense-categories.index') }}"
                        class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                        Update Expense Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
