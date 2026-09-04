<x-layouts.app title="Overseas Employers — Companies">
    <div class="space-y-6 max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Overseas Employers & Companies</h1>
                <p class="text-xs text-slate-400 mt-0.5">Manage international client companies, recruitment contracts, and overseas demand partners.</p>
            </div>
            @if(auth()->user()->hasRole(['superuser', 'head', 'pro']))
            <a href="{{ route('companies.create') }}"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Register Overseas Employer
            </a>
            @endif
        </div>

        <!-- Navigation Tabs -->
        @include('companies.partials.tabs')

        <!-- Overview Metric Badges -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Companies</p>
                <p class="text-2xl font-bold text-white mt-1">{{ \App\Models\Company::count() }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Active Employers</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1">{{ \App\Models\Company::where('status', 'active')->count() }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Active Demand Lots</p>
                <p class="text-2xl font-bold text-indigo-400 mt-1">{{ \App\Models\Demand::where('status', 'active')->count() }}</p>
            </div>
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Approved Quotas</p>
                <p class="text-2xl font-bold text-amber-400 mt-1">{{ \App\Models\Demand::where('status', 'active')->sum('total_quota') }}</p>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
            <form method="GET" action="{{ route('companies.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div class="sm:col-span-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search company name, code, contact person, CR license, or city..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <select name="country_id" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="">All Countries</option>
                        @foreach($countries as $c)
                            <option value="{{ $c->id }}" {{ request('country_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->iso_code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center space-x-2">
                    <select name="status" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['q', 'country_id', 'status']))
                        <a href="{{ route('companies.index') }}" class="p-2 text-slate-400 hover:text-slate-200 text-xs">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Companies Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950/60 border-b border-slate-800/80 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Company / Employer</th>
                            <th class="px-6 py-3.5">Country & City</th>
                            <th class="px-6 py-3.5">Commercial License</th>
                            <th class="px-6 py-3.5">Key Contact</th>
                            <th class="px-6 py-3.5">Demands</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-slate-300">
                        @forelse($companies as $company)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-9 h-9 rounded-xl bg-indigo-950/60 border border-indigo-500/30 flex items-center justify-center font-bold text-indigo-400 font-mono text-xs">
                                            {{ substr($company->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('companies.show', $company) }}" class="font-semibold text-white hover:text-indigo-400 transition">
                                                {{ $company->name }}
                                            </a>
                                            <p class="text-[11px] font-mono text-slate-400">{{ $company->code }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-1.5">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-mono bg-slate-800 text-indigo-300 border border-slate-700">
                                            {{ $company->country?->iso_code }}
                                        </span>
                                        <span class="text-slate-200 font-medium">{{ $company->country?->name }}</span>
                                    </div>
                                    @if($company->city)
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $company->city }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-mono text-slate-300">
                                    {{ $company->registration_number ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-slate-200 font-medium">{{ $company->contact_person ?? '—' }}</p>
                                    <div class="text-[11px] text-slate-400 space-y-0.5">
                                        @if($company->contact_phone)
                                            <p class="font-mono">{{ $company->contact_phone }}</p>
                                        @endif
                                        @if($company->contact_email)
                                            <p class="text-indigo-400/80 truncate max-w-[150px]">{{ $company->contact_email }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('demands.index', ['company_id' => $company->id]) }}"
                                        class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-lg bg-slate-800/80 hover:bg-slate-700 text-indigo-300 font-mono text-xs transition">
                                        <span>{{ $company->demands_count }} demands</span>
                                        <svg class="w-3 h-3 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    @if($company->status === 'active')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-800 text-slate-400 border border-slate-700">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-1.5 whitespace-nowrap">
                                    <a href="{{ route('companies.show', $company) }}"
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs transition">
                                        View
                                    </a>
                                    @if(auth()->user()->hasRole(['superuser', 'head', 'pro']))
                                    <a href="{{ route('companies.edit', $company) }}"
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('companies.toggle-status', $company) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-800/60 hover:bg-slate-700 text-xs {{ $company->status === 'active' ? 'text-amber-400' : 'text-emerald-400' }} transition">
                                            {{ $company->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                    <div class="max-w-sm mx-auto space-y-2">
                                        <svg class="w-10 h-10 mx-auto text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        <p class="text-sm font-semibold text-slate-400">No overseas employers found</p>
                                        <p class="text-xs text-slate-500">Register new foreign companies to attach government pre-approval demand lots.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($companies->hasPages())
                <div class="px-6 py-4 border-t border-slate-800/80">
                    {{ $companies->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
