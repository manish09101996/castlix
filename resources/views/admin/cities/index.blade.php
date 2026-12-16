<x-layouts.admin heading="Manage Cities">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <form method="POST" action="{{ route('admin.cities.store') }}" class="lg:col-span-4 rounded-2xl border border-gold-primary/20 bg-navy-card p-6 h-fit space-y-4">
            @csrf
            <h2 class="font-serif text-xl text-gold-primary">Add City</h2>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">City Name *</label>
                <input type="text" name="name" required placeholder="e.g. Jaipur" class="input-luxury">
            </div>
            <button type="submit" class="btn-gold w-full !text-xs">Add City</button>
        </form>

        <div class="lg:col-span-8 overflow-x-auto rounded-2xl border border-gold-primary/20 bg-navy-card">
            <table class="min-w-full divide-y divide-gold-primary/15 text-sm">
                <thead class="bg-navy-dark/70 text-left text-xs uppercase tracking-wider text-gold-primary">
                    <tr>
                        <th class="px-5 py-3.5">City Name</th>
                        <th class="px-5 py-3.5">Profiles</th>
                        <th class="px-5 py-3.5">Active</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gold-primary/10">
                    @foreach($cities as $city)
                        <tr>
                            <td class="px-5 py-3">
                                <form method="POST" action="{{ route('admin.cities.update', $city) }}" class="flex items-center gap-3">
                                    @csrf @method('PUT')
                                    <input type="text" name="name" value="{{ $city->name }}" class="input-luxury !w-44 !py-1.5">
                            </td>
                            <td class="px-5 py-3 text-xs text-cream-light/70">{{ $city->talent_profiles_count }}</td>
                            <td class="px-5 py-3">
                                    <input type="checkbox" name="is_active" value="1" @checked($city->is_active) class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
                            </td>
                            <td class="px-5 py-3 text-right space-x-2 text-xs">
                                    <button type="submit" class="text-gold-primary hover:underline">Save</button>
                                </form>
                                <form method="POST" action="{{ route('admin.cities.destroy', $city) }}" class="inline">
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
