<x-layouts.app title="Record PRO Commission — Inspire ERP">
    <div class="max-w-2xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Record PRO Referral Commission</h1>
                <p class="text-xs text-slate-400 mt-0.5">Authorize referral compensation for Public Relations Officers or field sourcing agents.</p>
            </div>
            <a href="{{ route('accounts.commissions.index') }}"
                class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700/80 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                &larr; Back to Commissions
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-6 shadow-sm">
            <form method="POST" action="{{ route('accounts.commissions.store') }}" class="space-y-4">
                @csrf

                <!-- PRO Selection -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">PRO Staff Member / Agent <span class="text-rose-400">*</span></label>
                    <select name="pro_id" required
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('pro_id') border-rose-500 @enderror">
                        <option value="">-- Select PRO Staff --</option>
                        @foreach($pros as $pro)
                            <option value="{{ $pro->id }}" {{ (old('pro_id', $selectedCandidate?->pro_id) == $pro->id) ? 'selected' : '' }}>
                                {{ $pro->name }} ({{ $pro->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('pro_id') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Candidate Selection -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Recruited Candidate <span class="text-rose-400">*</span></label>
                    <select name="candidate_id" required
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('candidate_id') border-rose-500 @enderror">
                        <option value="">-- Select Candidate --</option>
                        @foreach($candidates as $candidate)
                            <option value="{{ $candidate->id }}" {{ (old('candidate_id', $selectedCandidate?->id) == $candidate->id) ? 'selected' : '' }}>
                                {{ $candidate->candidate_code }} — {{ $candidate->full_name }}
                                @if($candidate->pro) [Assigned PRO: {{ $candidate->pro->name }}] @endif
                            </option>
                        @endforeach
                    </select>
                    @error('candidate_id') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Amount -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Commission Amount (NPR) <span class="text-rose-400">*</span></label>
                    <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" required placeholder="e.g. 15000"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 font-mono @error('amount') border-rose-500 @enderror">
                    @error('amount') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Remarks -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Remarks / Sourcing Details</label>
                    <textarea name="remarks" rows="3" placeholder="Sourcing notes, quota batch, or special agreement details..."
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 @error('remarks') border-rose-500 @enderror">{{ old('remarks') }}</textarea>
                    @error('remarks') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Submission buttons -->
                <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-800">
                    <a href="{{ route('accounts.commissions.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-white transition">
                        Cancel
                    </a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-5 py-2.5 rounded-xl text-xs transition shadow-lg shadow-indigo-600/20 flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Log Commission
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
