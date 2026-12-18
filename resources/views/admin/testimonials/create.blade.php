<x-layouts.admin heading="Add Testimonial">
    <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5 max-w-3xl">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Client / Agency Name *</label>
                <input type="text" name="client_name" value="{{ old('client_name') }}" required placeholder="e.g. Rhea Deshmukh" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Role / Company</label>
                <input type="text" name="role_company" value="{{ old('role_company') }}" placeholder="e.g. Leading Advertising Agency" class="input-luxury">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Quote Text *</label>
            <textarea name="quote" rows="4" required placeholder="CASTLIX made our casting process seamless and professional." class="input-luxury">{{ old('quote') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Display Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Upload Client Photo</label>
                <input type="file" name="photo" accept="image/*" class="text-xs text-cream-light/80 pt-1">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Or Photo URL</label>
                <input type="url" name="photo_url" value="{{ old('photo_url') }}" placeholder="https://..." class="input-luxury">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-cream-light">
            <input type="checkbox" name="is_active" value="1" checked class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
            <span>Active on Homepage</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-gold">Save Testimonial</button>
            <a href="{{ route('admin.testimonials.index') }}" class="btn-outline-gold">Cancel</a>
        </div>
    </form>
</x-layouts.admin>
