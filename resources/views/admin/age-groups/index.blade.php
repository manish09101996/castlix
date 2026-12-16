<x-layouts.admin heading="Manage Age Groups">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <form method="POST" action="{{ route('admin.age-groups.store') }}" class="lg:col-span-4 rounded-2xl border border-gold-primary/20 bg-navy-card p-6 h-fit space-y-4">
            @csrf
            <h2 class="font-serif text-xl text-gold-primary">Add Age Bracket</h2>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Label *</label>
                <input type="text" name="label" required placeholder="e.g. 31-40" class="input-luxury">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gold-primary mb-1">Min Age *</label>
                    <input type="number" name="min_age" min="0" max="99" required class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gold-primary mb-1">Max Age *</label>
                    <input type="number" name="max_age" min="0" max="99" required class="input-luxury">
                </div>
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-cream-light">
                <input type="checkbox" name="is_child_group" value="1" class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
                <span>Child Artist Bracket</span>
            </label>
            <button type="submit" class="btn-gold w-full !text-xs">Add Age Group</button>
        </form>

        <div class="lg:col-span-8 overflow-x-auto rounded-2xl border border-gold-primary/20 bg-navy-card">
            <table class="min-w-full divide-y divide-gold-primary/15 text-sm">
                <thead class="bg-navy-dark/70 text-left text-xs uppercase tracking-wider text-gold-primary">
                    <tr>
                        <th class="px-5 py-3.5">Label</th>
                        <th class="px-5 py-3.5">Min - Max</th>
                        <th class="px-5 py-3.5">Child?</th>
                        <th class="px-5 py-3.5">Active</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gold-primary/10">
                    @foreach($ageGroups as $group)
                        <tr>
                            <td class="px-5 py-3 font-semibold text-cream-light">{{ $group->label }}</td>
                            <td class="px-5 py-3 text-xs text-cream-light/75">{{ $group->min_age }} &ndash; {{ $group->max_age }} yrs</td>
                            <td class="px-5 py-3 text-xs">{{ $group->is_child_group ? 'Yes' : 'No' }}</td>
                            <td class="px-5 py-3 text-xs">{{ $group->is_active ? 'Active' : 'Hidden' }}</td>
                            <td class="px-5 py-3 text-right text-xs">
                                <form method="POST" action="{{ route('admin.age-groups.destroy', $group) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
