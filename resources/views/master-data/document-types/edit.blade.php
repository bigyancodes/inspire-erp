<x-layouts.app title="Edit Document Type — {{ $documentType->name }}">
    <div class="space-y-6 max-w-3xl mx-auto">
        
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Edit Document Type</h1>
                <p class="text-xs text-slate-400 mt-0.5">Modify requirements for {{ $documentType->name }} ({{ $documentType->code }}).</p>
            </div>
            <a href="{{ route('superuser.document-types.index') }}"
                class="inline-flex items-center text-xs text-slate-400 hover:text-slate-200 transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Document Types
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-xl">
            <form method="POST" action="{{ route('superuser.document-types.update', $documentType) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Name & Code -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Document Name <span class="text-rose-400">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $documentType->name) }}"
                            class="w-full bg-slate-950/80 border {{ $errors->has('name') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500" required>
                        @error('name')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">System Code <span class="text-rose-400">*</span></label>
                        <input type="text" name="code" value="{{ old('code', $documentType->code) }}" maxlength="50"
                            class="w-full bg-slate-950/80 border font-mono {{ $errors->has('code') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500" required>
                        @error('code')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Max Size & Extensions -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Max File Size (MB) <span class="text-rose-400">*</span></label>
                        <input type="number" name="max_file_size_mb" value="{{ old('max_file_size_mb', $documentType->max_file_size_mb) }}" min="1" max="50"
                            class="w-full bg-slate-950/80 border font-mono {{ $errors->has('max_file_size_mb') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500" required>
                        @error('max_file_size_mb')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Allowed Extensions <span class="text-rose-400">*</span></label>
                        <input type="text" name="allowed_extensions" value="{{ old('allowed_extensions', $documentType->allowed_extensions) }}"
                            class="w-full bg-slate-950/80 border font-mono {{ $errors->has('allowed_extensions') ? 'border-rose-500' : 'border-slate-800' }} rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500" required>
                        @error('allowed_extensions')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Flags: is_required & has_expiry -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <label class="flex items-start space-x-3 p-3.5 rounded-xl bg-slate-950/60 border border-slate-800/80 cursor-pointer hover:border-slate-700">
                        <input type="checkbox" name="is_required" value="1" {{ old('is_required', $documentType->is_required) ? 'checked' : '' }}
                            class="mt-0.5 rounded border-slate-700 text-indigo-600 focus:ring-indigo-500 bg-slate-900">
                        <div>
                            <span class="text-xs font-semibold text-slate-200 block">Mandatory Document</span>
                            <span class="text-[11px] text-slate-400">Flag as strictly required before candidate deployment</span>
                        </div>
                    </label>

                    <label class="flex items-start space-x-3 p-3.5 rounded-xl bg-slate-950/60 border border-slate-800/80 cursor-pointer hover:border-slate-700">
                        <input type="checkbox" name="has_expiry" value="1" {{ old('has_expiry', $documentType->has_expiry) ? 'checked' : '' }}
                            class="mt-0.5 rounded border-slate-700 text-indigo-600 focus:ring-indigo-500 bg-slate-900">
                        <div>
                            <span class="text-xs font-semibold text-slate-200 block">Requires Expiry Date</span>
                            <span class="text-[11px] text-slate-400">Enforce document expiration tracking & validity warnings</span>
                        </div>
                    </label>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Status <span class="text-rose-400">*</span></label>
                    <select name="status" class="w-full bg-slate-950/80 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="active" {{ old('status', $documentType->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $documentType->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Submit buttons -->
                <div class="pt-4 border-t border-slate-800 flex items-center justify-end space-x-3">
                    <a href="{{ route('superuser.document-types.index') }}"
                        class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                        Update Document Type
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
