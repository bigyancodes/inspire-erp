<x-layouts.app title="My Profile & Security">
    <div class="max-w-2xl mx-auto space-y-6">
        
        <div>
            <h1 class="text-xl font-bold text-white tracking-tight">Profile & Security Settings</h1>
            <p class="text-xs text-slate-400 mt-0.5">Manage your personal credentials and workstation security.</p>
        </div>

        <!-- User Information Card -->
        <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-300 mb-4">Account Information</h2>
            <div class="grid grid-cols-2 gap-4 text-xs">
                <div class="p-3 bg-slate-950/60 border border-slate-800/80 rounded-xl">
                    <span class="text-slate-500 block text-[11px]">Staff Name</span>
                    <span class="font-semibold text-white mt-0.5 block">{{ $user->name }}</span>
                </div>
                <div class="p-3 bg-slate-950/60 border border-slate-800/80 rounded-xl">
                    <span class="text-slate-500 block text-[11px]">Work Email</span>
                    <span class="font-semibold text-white mt-0.5 block">{{ $user->email }}</span>
                </div>
                <div class="p-3 bg-slate-950/60 border border-slate-800/80 rounded-xl">
                    <span class="text-slate-500 block text-[11px]">System Role</span>
                    <span class="font-semibold text-indigo-400 uppercase font-mono mt-0.5 block">{{ $user->role }}</span>
                </div>
                <div class="p-3 bg-slate-950/60 border border-slate-800/80 rounded-xl">
                    <span class="text-slate-500 block text-[11px]">Status</span>
                    <span class="font-semibold text-emerald-400 capitalize mt-0.5 block">{{ $user->status }}</span>
                </div>
            </div>
        </div>

        <!-- Password Change Card -->
        <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-300 mb-4">Update Password</h2>
            
            @if ($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-300 text-xs">
                    <ul class="space-y-1 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-semibold text-slate-300 mb-1">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required
                        class="w-full bg-slate-950/70 border border-slate-700 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-300 mb-1">New Password</label>
                        <input type="password" id="password" name="password" required
                            class="w-full bg-slate-950/70 border border-slate-700 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-300 mb-1">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="w-full bg-slate-950/70 border border-slate-700 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div class="pt-3 flex justify-end">
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-500 transition shadow-lg shadow-indigo-600/30">
                        Update Password
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-layouts.app>
