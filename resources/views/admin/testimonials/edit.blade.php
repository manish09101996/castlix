<x-layouts.admin :heading="'Edit Testimonial: ' . $testimonial->client_name">
    <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5 max-w-3xl">
        @csrf @method('PUT')

        <div class="flex items-center gap-4 pb-4 border-b border-gold-primary/15">
            <img src="{{ $testimonial->photo_url }}" alt="{{ $testimonial->client_name }}" class="h-20 w-20 rounded-full object-cover object-top border-2 border-gold-primary/70">
            <div>
                <p class="text-xs text-cream-light/70">Current client portrait preview</p>
                @if($testimonial->photo)
                    <label class="mt-2 inline-flex items-center gap-1.5 text-xs text-red-300">
                        <input type="checkbox" name="clear_photo" value="1" class="rounded bg-navy-dark border-red-400/40">
                        <span>Remove custom photo (use default)</span>
                    </label>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Client / Agency Name *</label>
                <input type="text" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" required class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Role / Company</label>
                <input type="text" name="role_company" value="{{ old('role_company', $testimonial->role_company) }}" class="input-luxury">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Quote Text *</label>
            <textarea name="quote" rows="4" required class="input-luxury">{{ old('quote', $testimonial->quote) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Display Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order) }}" min="0" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Replace Photo</label>
                <input type="file" name="photo" accept="image/*" class="text-xs text-cream-light/80 pt-1">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Or Photo URL</label>
                <input type="url" name="photo_url" value="{{ old('photo_url') }}" placeholder="https://..." class="input-luxury">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-cream-light">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active)) class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
            <span>Active on Homepage</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-gold">Update Testimonial</button>
            <a href="{{ route('admin.testimonials.index') }}" class="btn-outline-gold">Back</a>
        </div>
    </form>
</x-layouts.admin>
