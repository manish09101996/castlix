<x-layouts.admin heading="Registered Users">
    <form method="GET" class="flex flex-wrap gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email..." class="input-luxury !w-64">
        <select name="role" class="input-luxury !w-44">
            <option value="">All Roles</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            <option value="casting_director" @selected(request('role') === 'casting_director')>Casting Director</option>
            <option value="talent" @selected(request('role') === 'talent')>Talent</option>
        </select>
        <button type="submit" class="btn-outline-gold !text-xs">Filter</button>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-gold-primary/20 bg-navy-card">
        <table class="min-w-full divide-y divide-gold-primary/15 text-sm">
            <thead class="bg-navy-dark/70 text-left text-xs uppercase tracking-wider text-gold-primary">
                <tr>
                    <th class="px-5 py-3.5">User</th>
                    <th class="px-5 py-3.5">Role</th>
                    <th class="px-5 py-3.5">Phone / Company</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gold-primary/10">
                @foreach($users as $user)
                    <tr>
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-cream-light">{{ $user->name }}</p>
                            <p class="text-xs text-cream-light/60">{{ $user->email }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs uppercase tracking-wider text-gold-primary">{{ str_replace('_', ' ', $user->role) }}</td>
                        <td class="px-5 py-3.5 text-xs text-cream-light/75">
                            {{ $user->phone ?: 'N/A' }}
                            @if($user->company_name)<br><span class="text-cream-light/50">{{ $user->company_name }}</span>@endif
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="rounded-full px-3 py-1 text-[10px] font-semibold uppercase {{ $user->is_active ? 'bg-emerald-500/20 text-emerald-300' : 'bg-red-500/20 text-red-300' }}">
                                {{ $user->is_active ? 'Active' : 'Suspended' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-xs text-gold-primary hover:underline">
                                        {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $users->links() }}</div>
</x-layouts.admin>
