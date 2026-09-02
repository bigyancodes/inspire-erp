<x-layouts.app title="Staff Accounts Management">
    <div class="space-y-6 max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Staff & Access Control</h1>
                <p class="text-xs text-slate-400 mt-0.5">Manage employee accounts and role assignments for the ERP system.</p>
            </div>
            <a href="{{ route('superuser.users.create') }}"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add Staff Member
            </a>
        </div>

        <!-- Filters & Search -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4">
            <form method="GET" action="{{ route('superuser.users.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div class="sm:col-span-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, or phone..."
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <select name="role" class="w-full bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                        <option value="">All Roles</option>
                        @foreach($roles as $key => $name)
                            <option value="{{ $key }}" {{ request('role') === $key ? 'selected' : '' }}>{{ $name }}</option>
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
                    @if(request()->hasAny(['search', 'role', 'status']))
                        <a href="{{ route('superuser.users.index') }}" class="p-2 text-slate-400 hover:text-slate-200 text-xs">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950/60 border-b border-slate-800/80 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Staff Member</th>
                            <th class="px-6 py-3.5">Assigned Role</th>
                            <th class="px-6 py-3.5">Phone</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5">Created</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-slate-300">
                        @forelse($users as $staff)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-slate-200">
                                            {{ substr($staff->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white">{{ $staff->name }}</p>
                                            <p class="text-slate-400 text-[11px]">{{ $staff->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $roleColors = [
                                            'superuser' => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/30',
                                            'head' => 'bg-purple-500/10 text-purple-400 border-purple-500/30',
                                            'reception' => 'bg-teal-500/10 text-teal-400 border-teal-500/30',
                                            'pro' => 'bg-sky-500/10 text-sky-400 border-sky-500/30',
                                            'documentation' => 'bg-amber-500/10 text-amber-400 border-amber-500/30',
                                            'account' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30',
                                        ];
                                        $badgeClass = $roleColors[$staff->role] ?? 'bg-slate-800 text-slate-300 border-slate-700';
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium border {{ $badgeClass }}">
                                        {{ $roles[$staff->role] ?? strtoupper($staff->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-mono text-[11px] text-slate-400">
                                    {{ $staff->phone ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($staff->status === 'active')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-400">
                                    {{ $staff->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('superuser.users.edit', $staff) }}"
                                            class="px-2.5 py-1 text-slate-300 hover:text-white bg-slate-800 hover:bg-slate-700 rounded-lg text-xs transition">
                                            Edit
                                        </a>

                                        @if($staff->id !== auth()->id())
                                            <form method="POST" action="{{ route('superuser.users.toggle-status', $staff) }}" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    onclick="return confirm('Change status for {{ $staff->name }}?')"
                                                    class="px-2.5 py-1 rounded-lg text-xs transition {{ $staff->status === 'active' ? 'bg-rose-500/10 text-rose-400 hover:bg-rose-500/20' : 'bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20' }}">
                                                    {{ $staff->status === 'active' ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                    No staff accounts found matching your criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="px-6 py-4 border-t border-slate-800">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts.app>
