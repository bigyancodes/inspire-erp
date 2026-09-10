<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} - {{ config('app.name', 'Inspire ERP') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-slate-100 bg-slate-950 flex overflow-hidden selection:bg-indigo-500 selection:text-white"
    x-data="{ sidebarOpen: false, userDropdownOpen: false }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-cloak
        x-transition:enter="transition-opacity ease-linear duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-950/80 backdrop-blur-sm lg:hidden"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-slate-900 border-r border-slate-800/80 flex flex-col transition-transform duration-200 ease-in-out">
        
        <!-- Logo & Agency Info -->
        <div class="h-16 flex items-center justify-between px-5 border-b border-slate-800/80 bg-slate-900/50">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-indigo-400 flex items-center justify-center shadow-md shadow-indigo-500/20 text-white font-bold text-lg">
                    I
                </div>
                <div>
                    <span class="text-sm font-bold text-white tracking-tight">INSPIRE ERP</span>
                    <span class="block text-[10px] text-slate-400 uppercase tracking-wider font-semibold">Overseas Recruitment</span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6 text-xs font-medium">
            
            <!-- Main Section -->
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Core</p>
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Dashboard
                    </a>
                </div>
            </div>

            <!-- Operations Section (Reception, PRO, Documentation, Head, Superuser) -->
            @if(auth()->user()->hasRole(['reception', 'pro', 'documentation', 'head', 'superuser']))
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Operations</p>
                <div class="space-y-1">
                    <a href="{{ route('candidates.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('candidates.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('candidates.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>Candidates</span>
                        </div>
                        <span class="text-[10px] {{ request()->routeIs('candidates.*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-slate-300' }} px-1.5 py-0.5 rounded font-mono">{{ \App\Models\Candidate::count() }}</span>
                    </a>

                    <a href="{{ route('companies.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('companies.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('companies.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span>Employers (Companies)</span>
                        </div>
                        <span class="text-[10px] {{ request()->routeIs('companies.*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-slate-300' }} px-1.5 py-0.5 rounded font-mono">{{ \App\Models\Company::count() }}</span>
                    </a>

                    <a href="{{ route('demands.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('demands.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('demands.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Demands & Quotas</span>
                        </div>
                        <span class="text-[10px] {{ request()->routeIs('demands.*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-slate-300' }} px-1.5 py-0.5 rounded font-mono">{{ \App\Models\Demand::count() }}</span>
                    </a>

                    <a href="{{ route('lots.search') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('lots.*') ? 'bg-emerald-600 text-white font-semibold shadow-md shadow-emerald-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('lots.*') ? 'text-white' : 'text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span>Lot Search Directory</span>
                        </div>
                        <span class="text-[10px] {{ request()->routeIs('lots.*') ? 'bg-white/20 text-white' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' }} px-1.5 py-0.5 rounded font-mono">LIVE</span>
                    </a>
                </div>
            </div>
            @endif

            <!-- Processing Section (Documentation, Head, Superuser) -->
            @if(auth()->user()->hasRole(['documentation', 'head', 'superuser']))
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Processing & Deployment</p>
                <div class="space-y-1">
                    <a href="{{ route('documents.queue') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('documents.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('documents.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Document Verification</span>
                        </div>
                        @php $pendingDocCount = \App\Models\CandidateDocument::where('is_current', true)->where('verification_status', 'pending')->count(); @endphp
                        @if($pendingDocCount > 0)
                            <span class="text-[10px] {{ request()->routeIs('documents.*') ? 'bg-white/20 text-white' : 'bg-amber-500/20 text-amber-300 border border-amber-500/30' }} px-1.5 py-0.5 rounded font-mono font-bold">{{ $pendingDocCount }}</span>
                        @else
                            <span class="text-[10px] {{ request()->routeIs('documents.*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-slate-400' }} px-1.5 py-0.5 rounded font-mono">0</span>
                        @endif
                    </a>

                    <a href="{{ route('processing.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('processing.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('processing.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <span>Medical, Visa & FEIMS</span>
                        </div>
                        @php
                            $activeProcCount = \App\Models\CandidateProcessing::where('current_stage', '!=', \App\Models\CandidateProcessing::STAGE_COMPLETED)->count();
                        @endphp
                        <span class="text-[10px] {{ request()->routeIs('processing.*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-slate-400' }} px-1.5 py-0.5 rounded font-mono">{{ $activeProcCount }}</span>
                    </a>
                </div>
            </div>
            @endif

            <!-- Accounts Section (Account, Head, Superuser) -->
            @if(auth()->user()->hasRole(['account', 'head', 'superuser']))
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Finance & Accounts</p>
                <div class="space-y-1">
                    <a href="{{ route('accounts.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('accounts.index') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('accounts.index') ? 'text-white' : 'text-indigo-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span>Finance Overview</span>
                        </div>
                    </a>

                    <a href="{{ route('accounts.payments.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('accounts.payments.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('accounts.payments.*') ? 'text-white' : 'text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>Candidate Receipts</span>
                        </div>
                        <span class="text-[10px] {{ request()->routeIs('accounts.payments.*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-slate-300' }} px-1.5 py-0.5 rounded font-mono">
                            {{ \App\Models\CandidatePayment::count() }}
                        </span>
                    </a>

                    <a href="{{ route('accounts.expenses.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('accounts.expenses.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('accounts.expenses.*') ? 'text-white' : 'text-rose-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                            </svg>
                            <span>Expenses &amp; Vouchers</span>
                        </div>
                        @php $pendingExp = \App\Models\Expense::where('approval_status', 'pending')->count(); @endphp
                        @if($pendingExp > 0)
                            <span class="text-[10px] bg-amber-500/20 text-amber-300 border border-amber-500/30 px-1.5 py-0.5 rounded font-mono font-bold">{{ $pendingExp }}</span>
                        @else
                            <span class="text-[10px] bg-slate-800 text-slate-400 px-1.5 py-0.5 rounded font-mono">0</span>
                        @endif
                    </a>

                    <a href="{{ route('accounts.commissions.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('accounts.commissions.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('accounts.commissions.*') ? 'text-white' : 'text-amber-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>PRO Commissions</span>
                        </div>
                        @php $pendingCom = \App\Models\ProCommission::where('status', 'pending')->count(); @endphp
                        @if($pendingCom > 0)
                            <span class="text-[10px] bg-amber-500/20 text-amber-300 border border-amber-500/30 px-1.5 py-0.5 rounded font-mono font-bold">{{ $pendingCom }}</span>
                        @else
                            <span class="text-[10px] bg-slate-800 text-slate-400 px-1.5 py-0.5 rounded font-mono">0</span>
                        @endif
                    </a>
                </div>
            </div>
            @endif

            <!-- Dedicated PRO referral menu (PRO role only) -->
            @if(auth()->user()->isPro())
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Commissions</p>
                <div class="space-y-1">
                    <a href="{{ route('accounts.commissions.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('accounts.commissions.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>My Commissions</span>
                        </div>
                        <span class="text-[10px] bg-slate-800 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ auth()->user()->proCommissions()->count() }}</span>
                    </a>
                </div>
            </div>
            @endif

            <!-- Reception Receipts shortcut (Reception role only) -->
            @if(auth()->user()->isReception())
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Billing &amp; Receipts</p>
                <div class="space-y-1">
                    <a href="{{ route('accounts.payments.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('accounts.payments.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>Candidate Receipts</span>
                        </div>
                    </a>
                </div>
            </div>
            @endif

            <!-- Reports & Intelligence Section -->
            @if(auth()->user()->hasRole(['superuser', 'head', 'account', 'documentation']))
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Reports &amp; Intelligence</p>
                <div class="space-y-1">
                    <a href="{{ route('reports.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('reports.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('reports.*') ? 'text-white' : 'text-cyan-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Reports Hub</span>
                        </div>
                        <span class="text-[10px] {{ request()->routeIs('reports.*') ? 'bg-white/20 text-white' : 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20' }} px-1.5 py-0.5 rounded font-mono">4 HUBS</span>
                    </a>
                </div>
            </div>
            @endif

            <!-- Safety & Compliance Section (Head, Superuser) -->
            @if(auth()->user()->hasRole(['superuser', 'head']))
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Safety &amp; Compliance</p>
                <div class="space-y-1">
                    <a href="{{ route('safety.audit-logs') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('safety.audit-logs*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('safety.audit-logs*') ? 'text-white' : 'text-indigo-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Audit Trail</span>
                        </div>
                    </a>

                    <a href="{{ route('safety.trash') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('safety.trash*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('safety.trash*') ? 'text-white' : 'text-rose-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Trash Bin</span>
                        </div>
                    </a>

                    <a href="{{ route('safety.backups.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('safety.backups.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3 {{ request()->routeIs('safety.backups.*') ? 'text-white' : 'text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span>Backups &amp; Recovery</span>
                        </div>
                    </a>
                </div>
            </div>
            @endif

            <!-- Superuser System Section -->
            @if(auth()->user()->isSuperuser())
            <div>
                <p class="px-3 text-[10px] font-bold text-indigo-400 uppercase tracking-widest mb-2">System Administration</p>
                <div class="space-y-1">
                    <a href="{{ route('superuser.users.index') }}"
                        class="flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('superuser.users.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Staff Accounts</span>
                        </div>
                        <span class="text-[10px] bg-indigo-500/20 text-indigo-300 px-2 py-0.5 rounded font-semibold">{{ \App\Models\User::count() }}</span>
                    </a>
                </div>
            </div>

            <!-- Master Data Section -->
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Master Data</p>
                <div class="space-y-1">
                    <a href="{{ route('superuser.countries.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('superuser.countries.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Countries</span>
                        </div>
                        <span class="text-[10px] bg-slate-800 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ \App\Models\Country::count() }}</span>
                    </a>

                    <a href="{{ route('superuser.jobs.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('superuser.jobs.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>Job Trades</span>
                        </div>
                        <span class="text-[10px] bg-slate-800 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ \App\Models\JobCategory::count() }}</span>
                    </a>

                    <a href="{{ route('superuser.document-types.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('superuser.document-types.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Document Types</span>
                        </div>
                        <span class="text-[10px] bg-slate-800 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ \App\Models\DocumentType::count() }}</span>
                    </a>

                    <a href="{{ route('superuser.expense-categories.index') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('superuser.expense-categories.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Expense Categories</span>
                        </div>
                        <span class="text-[10px] bg-slate-800 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ \App\Models\ExpenseCategory::count() }}</span>
                    </a>
                </div>
            </div>
            @endif
        </nav>

        <!-- Current User Role Footer -->
        <div class="p-3 border-t border-slate-800/80 bg-slate-900/60">
            <div class="flex items-center space-x-3 p-2 rounded-xl bg-slate-800/50">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center font-bold text-xs text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-slate-400 uppercase tracking-wide font-mono">{{ auth()->user()->role }}</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- Top Navbar -->
        <header class="h-16 bg-slate-900/80 backdrop-blur-md border-b border-slate-800/80 flex items-center justify-between px-4 sm:px-6 z-30">
            <div class="flex items-center space-x-4">
                <button @click="sidebarOpen = true" class="lg:hidden text-slate-400 hover:text-white p-2 rounded-lg bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="relative hidden sm:block">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" id="global-search-input" placeholder="Search Candidate ID, Passport, Phone..."
                        class="w-80 bg-slate-950/60 border border-slate-800 rounded-xl pl-9 pr-4 py-1.5 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Role Badge & Profile Dropdown -->
            <div class="flex items-center space-x-3">
                @php
                    $roleColors = [
                        'superuser' => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/30',
                        'head' => 'bg-purple-500/10 text-purple-400 border-purple-500/30',
                        'reception' => 'bg-teal-500/10 text-teal-400 border-teal-500/30',
                        'pro' => 'bg-sky-500/10 text-sky-400 border-sky-500/30',
                        'documentation' => 'bg-amber-500/10 text-amber-400 border-amber-500/30',
                        'account' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30',
                    ];
                    $badgeClass = $roleColors[auth()->user()->role] ?? 'bg-slate-800 text-slate-300 border-slate-700';
                @endphp
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $badgeClass }}">
                    <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-current"></span>
                    {{ \App\Models\User::ROLES[auth()->user()->role] ?? strtoupper(auth()->user()->role) }}
                </span>

                <!-- Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.outside="open = false"
                        class="flex items-center space-x-2 text-xs font-semibold text-slate-300 hover:text-white p-1.5 rounded-xl hover:bg-slate-800 transition">
                        <div class="w-7 h-7 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-slate-200">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="hidden md:inline">{{ auth()->user()->name }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" x-cloak
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-48 rounded-xl bg-slate-900 border border-slate-800 shadow-xl py-1 z-50 text-xs">
                        
                        <div class="px-3 py-2 border-b border-slate-800">
                            <p class="font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-slate-400 truncate">{{ auth()->user()->email }}</p>
                        </div>

                        <a href="{{ route('profile.show') }}" class="block px-3 py-2 text-slate-300 hover:bg-slate-800 hover:text-white">
                            Security & Password
                        </a>

                        @if(auth()->user()->isSuperuser())
                            <a href="{{ route('superuser.users.index') }}" class="block px-3 py-2 text-indigo-400 hover:bg-slate-800">
                                Staff Management
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-800">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 text-rose-400 hover:bg-slate-800 hover:text-rose-300">
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Body Content -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 bg-slate-950">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 text-sm flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-300 text-sm flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm">
                    <div class="flex items-center font-bold mb-1 text-rose-300">
                        <svg class="w-5 h-5 mr-2 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>Please correct the errors below:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs text-rose-400/90 pl-1 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
