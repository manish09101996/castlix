<x-layouts.admin heading="Add Client">
    <form method="POST" action="{{ route('admin.clients.store') }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5 max-w-3xl">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Client Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Reebok" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="input-luxury">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Website URL (Optional)</label>
            <input type="url" name="website_url" value="{{ old('website_url') }}" placeholder="https://www.example.com" class="input-luxury">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Upload Logo Image *</label>
                <input type="file" name="logo" accept="image/*,.svg" class="text-xs text-cream-light/80">
                <p class="mt-1 text-[11px] text-cream-light/50">PNG, SVG, JPG, or WebP (max 4 MB).</p>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Or Logo Image URL</label>
                <input type="url" name="logo_url" value="{{ old('logo_url') }}" placeholder="https://..." class="input-luxury">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-cream-light">
            <input type="checkbox" name="is_active" value="1" checked class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
            <span>Active (visible on homepage carousel)</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-gold">Add Client</button>
            <a href="{{ route('admin.clients.index') }}" class="btn-outline-gold">Cancel</a>
        </div>
    </form>
</x-layouts.admin>
