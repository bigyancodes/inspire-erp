<x-layouts.guest>
    <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 shadow-2xl rounded-2xl p-8 sm:p-10 relative overflow-hidden" x-data="{
        fill(email, pass) {
            document.getElementById('input-email').value = email;
            document.getElementById('input-password').value = pass;
        }
    }">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="flex items-center space-x-3 mb-8">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-indigo-600 to-indigo-400 flex items-center justify-center shadow-lg shadow-indigo-500/25">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Manpower ERP</h1>
                <p class="text-xs text-slate-400 font-medium">Enterprise Candidate & Agency System</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-300 text-sm">
                <ul class="space-y-1 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="input-email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Official Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>
                    <input type="email" id="input-email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full bg-slate-950/70 border border-slate-700/80 rounded-xl pl-11 pr-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
                        placeholder="staff@agency.com">
                </div>
            </div>

            <div>
                <label for="input-password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Staff Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <input type="password" id="input-password" name="password" required
                        class="w-full bg-slate-950/70 border border-slate-700/80 rounded-xl pl-11 pr-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
                        placeholder="••••••••">
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center text-slate-400 hover:text-slate-300 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-slate-800 border-slate-700 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-0">
                    <span class="ml-2">Keep me signed in</span>
                </label>
                <span class="text-slate-500">Private Agency Portal</span>
            </div>

            <button type="submit" id="btn-login"
                class="w-full flex items-center justify-center py-3 px-4 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/30 cursor-pointer">
                Sign In to Workstation
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

        <!-- Development Quick Logins -->
        <div class="mt-8 pt-6 border-t border-slate-800/80">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Quick Fill (Local Testing)</span>
                <span class="text-[10px] bg-slate-800 text-indigo-400 px-2 py-0.5 rounded font-mono">pwd: password123</span>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" @click="fill('superuser@erp.local', 'password123')"
                    class="px-2.5 py-1.5 text-xs font-medium rounded-lg bg-indigo-500/10 border border-indigo-500/30 text-indigo-300 hover:bg-indigo-500/20 text-center transition">
                    Superuser
                </button>
                <button type="button" @click="fill('head@erp.local', 'password123')"
                    class="px-2.5 py-1.5 text-xs font-medium rounded-lg bg-purple-500/10 border border-purple-500/30 text-purple-300 hover:bg-purple-500/20 text-center transition">
                    Head
                </button>
                <button type="button" @click="fill('reception@erp.local', 'password123')"
                    class="px-2.5 py-1.5 text-xs font-medium rounded-lg bg-teal-500/10 border border-teal-500/30 text-teal-300 hover:bg-teal-500/20 text-center transition">
                    Reception
                </button>
                <button type="button" @click="fill('pro@erp.local', 'password123')"
                    class="px-2.5 py-1.5 text-xs font-medium rounded-lg bg-sky-500/10 border border-sky-500/30 text-sky-300 hover:bg-sky-500/20 text-center transition">
                    PRO
                </button>
                <button type="button" @click="fill('documentation@erp.local', 'password123')"
                    class="px-2.5 py-1.5 text-xs font-medium rounded-lg bg-amber-500/10 border border-amber-500/30 text-amber-300 hover:bg-amber-500/20 text-center transition">
                    Doc Officer
                </button>
                <button type="button" @click="fill('account@erp.local', 'password123')"
                    class="px-2.5 py-1.5 text-xs font-medium rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 hover:bg-emerald-500/20 text-center transition">
                    Account
                </button>
            </div>
        </div>
    </div>
</x-layouts.guest>
