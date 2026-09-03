<x-layouts.app title="Job Trades & Categories — Master Data">
    <div class="space-y-6 max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Master Data Management</h1>
                <p class="text-xs text-slate-400 mt-0.5">Define overseas labour categories, trades, skills levels, and job codes.</p>
            </div>
            <a href="{{ route('superuser.jobs.create') }}"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add Job Trade
            </a>
        </div>

        <!-- Master Data Tabs -->
        @include('master-data.partials.tabs')

        <!-- Filters & Search -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
            <form method="GET" action="{{ route('superuser.jobs.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div class="sm:col-span-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search job title or trade code..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <select name="skill_level" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="">All Skill Levels</option>
                        @foreach($skillLevels as $key => $label)
                            <option value="{{ $key }}" {{ request('skill_level') === $key ? 'selected' : '' }}>{{ $label }}</option>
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
                    @if(request()->hasAny(['search', 'skill_level', 'status']))
                        <a href="{{ route('superuser.jobs.index') }}" class="p-2 text-slate-400 hover:text-slate-200 text-xs">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Jobs Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950/60 border-b border-slate-800/80 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Job Title / Trade</th>
                            <th class="px-6 py-3.5">Trade Code</th>
                            <th class="px-6 py-3.5">Skill Level</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-slate-300">
                        @forelse($jobs as $job)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-white">{{ $job->name }}</p>
                                </td>
                                <td class="px-6 py-4 font-mono font-bold text-indigo-400">
                                    {{ $job->code }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $skillBadge = match($job->skill_level) {
                                            'unskilled' => 'bg-slate-500/10 text-slate-300 border-slate-500/30',
                                            'semi_skilled' => 'bg-amber-500/10 text-amber-400 border-amber-500/30',
                                            'skilled' => 'bg-sky-500/10 text-sky-400 border-sky-500/30',
                                            'professional' => 'bg-purple-500/10 text-purple-400 border-purple-500/30',
                                            default => 'bg-slate-800 text-slate-300 border-slate-700',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium border {{ $skillBadge }}">
                                        {{ $skillLevels[$job->skill_level] ?? ucfirst($job->skill_level) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($job->status === 'active')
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
                                    <a href="{{ route('superuser.jobs.edit', $job) }}"
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('superuser.jobs.toggle-status', $job) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs transition {{ $job->status === 'active' ? 'bg-amber-500/10 text-amber-400 hover:bg-amber-500/20 border border-amber-500/30' : 'bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20 border border-emerald-500/30' }}"
                                            onclick="return confirm('Toggle status for {{ $job->name }}?')">
                                            {{ $job->status === 'active' ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                    <p class="text-sm">No job trades found.</p>
                                    <a href="{{ route('superuser.jobs.create') }}" class="mt-2 inline-block text-xs text-indigo-400 hover:underline">Add your first job trade</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($jobs->hasPages())
                <div class="px-6 py-4 border-t border-slate-800/80 bg-slate-950/40">
                    {{ $jobs->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
