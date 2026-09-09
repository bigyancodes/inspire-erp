<x-layouts.app title="Workstation Dashboard — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Workstation Welcome Banner -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-950/40 to-slate-900 border border-slate-800 p-6 sm:p-8 shadow-sm">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            ● WORKSTATION ACTIVE
                        </span>
                        <span class="text-xs text-slate-400">• {{ now()->toFormattedDateString() }}</span>
                    </div>
                    <h1 class="text-2xl font-bold text-white mt-1.5">Welcome, {{ $user->name }}</h1>
                    @php
                        $deskTitle = match($user->role) {
                            \App\Models\User::ROLE_RECEPTION => 'Intake & Registration Desk',
                            \App\Models\User::ROLE_PRO => 'PRO Portal & Sourcing Desk',
                            \App\Models\User::ROLE_DOCUMENTATION => 'Operations & Deployment Desk',
                            \App\Models\User::ROLE_ACCOUNT => 'Accounts & Financial Clearance',
                            default => 'Executive Intelligence & Operations Control',
                        };
                    @endphp
                    <p class="text-xs text-indigo-400 font-semibold mt-0.5">{{ $deskTitle }}</p>
                    <p class="text-xs text-slate-400 mt-1 max-w-2xl">
                        Role: <strong class="text-slate-200 uppercase font-mono">{{ \App\Models\User::ROLES[$user->role] ?? $user->role }}</strong>. 
                        Inspire Overseas Recruitment Operations &amp; Deployment ERP.
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    @if($user->isHead() || $user->isSuperuser())
                        <a href="{{ route('reports.index') }}"
                            class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Executive Reports Hub
                        </a>
                    @endif
                    <a href="{{ route('profile.show') }}"
                        class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition">
                        My Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- Role-Specific Operational Workstation Content -->
        @if($user->isReception())
            @include('dashboard.roles.reception', ['data' => $data])
        @elseif($user->isPro())
            @include('dashboard.roles.pro', ['data' => $data])
        @elseif($user->isDocumentation())
            @include('dashboard.roles.documentation', ['data' => $data])
        @elseif($user->isAccount())
            @include('dashboard.roles.account', ['data' => $data])
        @elseif($user->isHead() || $user->isSuperuser())
            @include('dashboard.roles.head', ['data' => $data])
        @endif

        <!-- Overseas Candidate Lifecycle Pipeline Strip -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-300">Overseas Candidate Lifecycle Pipeline</h2>
                <span class="text-[10px] text-indigo-400 font-mono">Standard Operating Procedure</span>
            </div>
            
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2">
                @php
                    $steps = [
                        ['num' => '01', 'name' => 'Registration', 'role' => 'Reception / PRO'],
                        ['num' => '02', 'name' => 'Documents', 'role' => 'Reception / Doc'],
                        ['num' => '03', 'name' => 'Interview', 'role' => 'PRO / Client'],
                        ['num' => '04', 'name' => 'Medical', 'role' => 'Documentation'],
                        ['num' => '05', 'name' => 'MOL / Permit', 'role' => 'Documentation'],
                        ['num' => '06', 'name' => 'Visa Endorse', 'role' => 'Documentation'],
                        ['num' => '07', 'name' => 'FEIMS Labour', 'role' => 'Documentation'],
                        ['num' => '08', 'name' => 'Deployment', 'role' => 'Ticketing / Doc'],
                    ];
                @endphp
                @foreach($steps as $step)
                    <div class="bg-slate-950/70 border border-slate-800/80 rounded-xl p-2.5 flex flex-col justify-between hover:border-slate-700 transition group">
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
    </div>
</x-layouts.app>
