<x-layouts.app title="Dashboard">
    <div class="space-y-6 max-w-7xl mx-auto">

        <!-- Welcome Banner -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-950/40 to-slate-900 border border-slate-800 p-6 sm:p-8">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                            WORKSTATION ACTIVE
                        </span>
                        <span class="text-xs text-slate-400">• {{ now()->toFormattedDateString() }}</span>
                    </div>
                    <h1 class="text-2xl font-bold text-white mt-1">Welcome, {{ $user->name }}</h1>
                    <p class="text-xs text-slate-400 mt-1 max-w-2xl">
                        Logged in as <strong class="text-slate-200 uppercase font-mono">{{ $user->role }}</strong>. 
                        Overseas Recruitment ERP Operations & Candidate Lifecycle Management System.
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    @if($user->isSuperuser())
                        <a href="{{ route('superuser.users.index') }}"
                            class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Manage Staff Accounts
                        </a>
                    @endif
                    <a href="{{ route('profile.show') }}"
                        class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition">
                        My Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- Candidate Lifecycle Pipeline Visualizer -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-300">Overseas Candidate Lifecycle Pipeline</h2>
                <span class="text-[10px] text-indigo-400 font-mono">Standard Operating Flow</span>
            </div>
            
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2">
                @php
                    $steps = [
                        ['num' => '01', 'name' => 'Registration', 'role' => 'Reception / PRO'],
                        ['num' => '02', 'name' => 'Documents', 'role' => 'Reception / Doc'],
                        ['num' => '03', 'name' => 'Interview', 'role' => 'PRO / Client'],
                        ['num' => '04', 'name' => 'Medical', 'role' => 'Documentation'],
                        ['num' => '05', 'name' => 'MOL / Permit', 'role' => 'Documentation'],
                        ['num' => '06', 'name' => 'Visa', 'role' => 'Documentation'],
                        ['num' => '07', 'name' => 'FEIMS Labour', 'role' => 'Documentation'],
                        ['num' => '08', 'name' => 'Deployment', 'role' => 'Ticketing / Doc'],
                    ];
                @endphp
                @foreach($steps as $step)
                    <div class="bg-slate-950/70 border border-slate-800/80 rounded-xl p-3 flex flex-col justify-between hover:border-slate-700 transition group">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-mono text-indigo-400 font-bold">{{ $step['num'] }}</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-700 group-hover:bg-indigo-400 transition"></span>
                        </div>
                        <div class="mt-2">
                            <p class="text-xs font-semibold text-white truncate">{{ $step['name'] }}</p>
                            <p class="text-[10px] text-slate-400 truncate">{{ $step['role'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Role Metrics Overview -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($metrics as $key => $val)
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">{{ str_replace('_', ' ', $key) }}</p>
                        <p class="text-2xl font-bold text-white mt-1">{{ $val }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700/60 flex items-center justify-center text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Milestone Status Card -->
        <div class="bg-slate-900/50 border border-slate-800 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <h3 class="text-sm font-bold text-white">System Milestone Progress</h3>
                </div>
                <span class="text-xs text-slate-400">Milestone A: Foundation & Access Control</span>
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between text-xs p-3 rounded-xl bg-slate-950/60 border border-slate-800/60">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-slate-200 font-medium">Phase 01: Local Environment Setup (PHP 8.4, Composer, Node/npm, MySQL 8)</span>
                    </div>
                    <span class="text-[10px] font-mono text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded">COMPLETED</span>
                </div>

                <div class="flex items-center justify-between text-xs p-3 rounded-xl bg-slate-950/60 border border-slate-800/60">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-slate-200 font-medium">Phase 02: Laravel Application Scaffolding & Tailwind/Alpine UI Shell</span>
                    </div>
                    <span class="text-[10px] font-mono text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded">COMPLETED</span>
                </div>

                <div class="flex items-center justify-between text-xs p-3 rounded-xl bg-slate-950/60 border border-slate-800/60">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-slate-200 font-medium">Phase 03: Session Auth, 6 Locked Roles, Gates, Policies, & Staff Control</span>
                    </div>
                    <span class="text-[10px] font-mono text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded">COMPLETED</span>
                </div>

                <div class="flex items-center justify-between text-xs p-3 rounded-xl bg-slate-950/40 border border-slate-800/40 opacity-75">
                    <div class="flex items-center space-x-2.5">
                        <span class="w-4 h-4 rounded-full border border-slate-600 flex items-center justify-center text-[10px] text-slate-400">4</span>
                        <span class="text-slate-400 font-medium">Phase 04: Master Data (Countries, Job Categories, Document Types, Expense Categories)</span>
                    </div>
                    <span class="text-[10px] font-mono text-indigo-400 bg-indigo-500/10 px-2 py-0.5 rounded">NEXT UP</span>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>
