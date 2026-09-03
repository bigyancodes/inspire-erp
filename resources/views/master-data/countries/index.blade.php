<x-layouts.app title="Destination Countries — Master Data">
    <div class="space-y-6 max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Master Data Management</h1>
                <p class="text-xs text-slate-400 mt-0.5">Configure overseas destination countries, currencies, and international dialing codes.</p>
            </div>
            <a href="{{ route('superuser.countries.create') }}"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add Destination Country
            </a>
        </div>

        <!-- Master Data Tabs -->
        @include('master-data.partials.tabs')

        <!-- Filters & Search -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
            <form method="GET" action="{{ route('superuser.countries.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search country name, ISO code, dial code, or currency..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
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
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('superuser.countries.index') }}" class="p-2 text-slate-400 hover:text-slate-200 text-xs">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Countries Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950/60 border-b border-slate-800/80 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Country Name</th>
                            <th class="px-6 py-3.5">ISO Code</th>
                            <th class="px-6 py-3.5">Dial Code</th>
                            <th class="px-6 py-3.5">Currency</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-slate-300">
                        @forelse($countries as $country)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-indigo-400 font-mono text-xs">
                                            {{ $country->iso_code }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white">{{ $country->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono font-bold text-slate-300">
                                    {{ $country->iso_code }}
                                </td>
                                <td class="px-6 py-4 font-mono text-slate-400">
                                    {{ $country->dial_code ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-mono text-slate-300">{{ $country->currency_code }}</span>
                                    @if($country->currency_symbol)
                                        <span class="text-slate-500 ml-1">({{ $country->currency_symbol }})</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($country->status === 'active')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-800 text-slate-400 border border-slate-700">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('superuser.countries.edit', $country) }}"
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('superuser.countries.toggle-status', $country) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs transition {{ $country->status === 'active' ? 'bg-amber-500/10 text-amber-400 hover:bg-amber-500/20 border border-amber-500/30' : 'bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20 border border-emerald-500/30' }}"
                                            onclick="return confirm('Toggle status for {{ $country->name }}?')">
                                            {{ $country->status === 'active' ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                    <p class="text-sm">No destination countries found.</p>
                                    <a href="{{ route('superuser.countries.create') }}" class="mt-2 inline-block text-xs text-indigo-400 hover:underline">Add your first destination country</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($countries->hasPages())
                <div class="px-6 py-4 border-t border-slate-800/80 bg-slate-950/40">
                    {{ $countries->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
