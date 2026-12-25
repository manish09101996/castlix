<x-layouts.admin :heading="'Edit Client: ' . $client->name">
    <form method="POST" action="{{ route('admin.clients.update', $client) }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5 max-w-3xl">
        @csrf
        @method('PUT')

        @if($client->logo_url)
            <div class="flex items-center gap-5 pb-4 border-b border-gold-primary/15">
                <div class="h-20 w-44 rounded-xl bg-white/95 p-3 flex items-center justify-center border border-gold-primary/30">
                    <img src="{{ $client->logo_url }}" alt="{{ $client->name }}" class="max-h-full max-w-full object-contain">
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-gold-primary font-semibold">Current Client Logo</p>
                    <p class="text-xs text-cream-light/65 mt-1">Upload a new file or paste a URL below to replace it.</p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Client Name *</label>
                <input type="text" name="name" value="{{ old('name', $client->name) }}" required class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $client->sort_order) }}" min="0" class="input-luxury">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Website URL (Optional)</label>
            <input type="url" name="website_url" value="{{ old('website_url', $client->website_url) }}" placeholder="https://www.example.com" class="input-luxury">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Replace Logo Image</label>
                <input type="file" name="logo" accept="image/*,.svg" class="text-xs text-cream-light/80">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Or Logo Image URL</label>
                <input type="url" name="logo_url" value="{{ old('logo_url') }}" placeholder="https://..." class="input-luxury">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-cream-light">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $client->is_active)) class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
            <span>Active (visible on homepage carousel)</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-gold">Update Client</button>
            <a href="{{ route('admin.clients.index') }}" class="btn-outline-gold">Back</a>
        </div>
    </form>
</x-layouts.admin>
