<x-layouts.admin heading="Our Clients Manager">
    <!-- Carousel Settings Card -->
    <form method="POST" action="{{ route('admin.clients.settings') }}"
          class="mb-8 rounded-2xl border border-gold-primary/20 bg-navy-card p-6 space-y-5">
        @csrf
        @method('PUT')
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gold-primary/15 pb-3">
            <div>
                <h2 class="font-serif text-xl text-gold-primary">Carousel Settings</h2>
                <p class="text-xs text-cream-light/65">Configure the homepage &ldquo;Our Clients&rdquo; logo carousel behavior.</p>
            </div>
            <button type="submit" class="btn-gold !px-5 !py-2 !text-xs">Save Carousel Settings</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Section Heading *</label>
                <input type="text" name="clients_heading" value="{{ old('clients_heading', $carouselSettings['clients_heading']) }}" required class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Desktop Slides Per View (1-6) *</label>
                <input type="number" name="clients_per_view" value="{{ old('clients_per_view', $carouselSettings['clients_per_view']) }}" min="1" max="6" required class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Autoplay Interval (ms) *</label>
                <input type="number" name="clients_interval" value="{{ old('clients_interval', $carouselSettings['clients_interval']) }}" min="1000" max="15000" step="250" required class="input-luxury">
            </div>
            <div class="pb-2">
                <label class="inline-flex items-center gap-2.5 text-sm text-cream-light cursor-pointer">
                    <input type="checkbox" name="clients_autoplay" value="1" @checked(old('clients_autoplay', $carouselSettings['clients_autoplay']))
                           class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
                    <span>Enable Autoplay</span>
                </label>
            </div>
        </div>
    </form>

    <!-- Clients List Header -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <p class="text-xs text-cream-light/70">
            Active clients appear on the homepage carousel ordered by <strong>Sort Order</strong>.
        </p>
        <a href="{{ route('admin.clients.create') }}" class="btn-gold !text-xs">+ Add Client</a>
    </div>

    <!-- Clients Table -->
    <div class="overflow-x-auto rounded-2xl border border-gold-primary/20 bg-navy-card">
        <table class="min-w-full divide-y divide-gold-primary/15 text-sm">
            <thead class="bg-navy-dark/70 text-left text-xs uppercase tracking-wider text-gold-primary">
                <tr>
                    <th class="px-5 py-3.5">Logo</th>
                    <th class="px-5 py-3.5">Client Name</th>
                    <th class="px-5 py-3.5">Website URL</th>
                    <th class="px-5 py-3.5">Sort Order</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gold-primary/10">
                @forelse($clients as $client)
                    <tr class="hover:bg-navy-dark/40">
                        <td class="px-5 py-3.5">
                            <div class="h-12 w-28 rounded-xl bg-white/95 p-2 flex items-center justify-center border border-gold-primary/25">
                                @if($client->logo_url)
                                    <img src="{{ $client->logo_url }}" alt="{{ $client->name }}" class="max-h-full max-w-full object-contain">
                                @else
                                    <span class="text-[11px] font-semibold text-navy-dark">{{ $client->name }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-cream-light">{{ $client->name }}</td>
                        <td class="px-5 py-3.5 text-xs text-cream-light/70">
                            @if($client->website_url)
                                <a href="{{ $client->website_url }}" target="_blank" rel="noopener" class="text-gold-primary hover:underline">{{ $client->website_url }}</a>
                            @else
                                <span class="text-cream-light/40">&mdash;</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-xs text-cream-light/80">#{{ $client->sort_order }}</td>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('admin.clients.toggle-active', $client) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="rounded-full px-3 py-1 text-[10px] font-bold uppercase {{ $client->is_active ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-navy-dark' }}">
                                    {{ $client->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-3 text-xs whitespace-nowrap">
                            <a href="{{ route('admin.clients.edit', $client) }}" class="text-gold-primary hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.clients.destroy', $client) }}" class="inline" onsubmit="return confirm('Delete this client?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-cream-light/65">
                            No clients added yet. Click &ldquo;+ Add Client&rdquo; to add one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
