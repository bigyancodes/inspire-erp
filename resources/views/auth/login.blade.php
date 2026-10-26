<x-layouts.guest>
    <div class="bg-white border border-slate-200 shadow-md rounded-2xl p-8 sm:p-10 relative overflow-hidden" x-data="{
        fill(email, pass) {
            document.getElementById('input-email').value = email;
            document.getElementById('input-password').value = pass;
        }
    }">
        <div class="flex items-center space-x-3 mb-8">
            <div class="w-11 h-11 rounded-xl bg-indigo-600 flex items-center justify-center shadow-xs text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight">Inspire ERP</h1>
                <p class="text-xs text-slate-500 font-medium">Enterprise Candidate &amp; Agency System</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <ul class="space-y-1 list-disc list-inside text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="input-email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Official Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>
                    <input type="email" id="input-email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full bg-white border border-slate-300 rounded-xl pl-11 pr-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition"
                        placeholder="staff@agency.com">
                </div>
            </div>

            <div>
                <label for="input-password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Staff Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <input type="password" id="input-password" name="password" required
                        class="w-full bg-white border border-slate-300 rounded-xl pl-11 pr-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition"
                        placeholder="••••••••">
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center text-slate-600 hover:text-slate-800 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="ml-2">Keep me signed in</span>
                </label>
                <span class="text-slate-400">Private Agency Portal</span>
            </div>

            <button type="submit" id="btn-login"
                class="w-full flex items-center justify-center py-2.5 px-4 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 transition shadow-xs cursor-pointer">
                Sign In to Workstation
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

        <!-- Development Quick Logins -->
        <div class="mt-8 pt-6 border-t border-slate-200">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Quick Fill (Local Testing)</span>
                <span class="text-[10px] bg-slate-100 text-indigo-700 border border-slate-200 px-2 py-0.5 rounded font-mono">pwd: password123</span>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" @click="fill('superuser@erp.local', 'password123')"
                    class="px-2.5 py-1.5 text-xs font-semibold rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-700 hover:bg-indigo-100 text-center transition">
                    Superuser
                </button>
                <button type="button" @click="fill('head@erp.local', 'password123')"
                    class="px-2.5 py-1.5 text-xs font-semibold rounded-lg bg-purple-50 border border-purple-200 text-purple-700 hover:bg-purple-100 text-center transition">
                    Head
                </button>
                <button type="button" @click="fill('reception@erp.local', 'password123')"
                    class="px-2.5 py-1.5 text-xs font-semibold rounded-lg bg-teal-50 border border-teal-200 text-teal-700 hover:bg-teal-100 text-center transition">
                    Reception
                </button>
                <button type="button" @click="fill('pro@erp.local', 'password123')"
                    class="px-2.5 py-1.5 text-xs font-semibold rounded-lg bg-sky-50 border border-sky-200 text-sky-700 hover:bg-sky-100 text-center transition">
                    PRO
                </button>
                <button type="button" @click="fill('documentation@erp.local', 'password123')"
                    class="px-2.5 py-1.5 text-xs font-semibold rounded-lg bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100 text-center transition">
                    Doc Officer
                </button>
                <button type="button" @click="fill('account@erp.local', 'password123')"
                    class="px-2.5 py-1.5 text-xs font-semibold rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 hover:bg-emerald-100 text-center transition">
                    Account
                </button>
            </div>
        </div>
    </div>
</x-layouts.guest>
