<x-layouts.admin heading="Add Team Member">
    <form method="POST" action="{{ route('admin.team.store') }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5 max-w-3xl">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Role / Designation *</label>
                <input type="text" name="designation" value="{{ old('designation') }}" required class="input-luxury">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">City</label>
                <input type="text" name="city" value="{{ old('city') }}" placeholder="Mumbai" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">LinkedIn URL</label>
                <input type="url" name="linkedin_url" value="{{ old('linkedin_url') }}" class="input-luxury">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Upload Photo</label>
                <input type="file" name="photo" accept="image/*" class="text-xs text-cream-light/80">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Or Photo URL</label>
                <input type="url" name="photo_url" value="{{ old('photo_url') }}" class="input-luxury">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Bio</label>
            <textarea name="bio" rows="3" class="input-luxury">{{ old('bio') }}</textarea>
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-cream-light">
            <input type="checkbox" name="is_active" value="1" checked class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
            <span>Active on /our-team</span>
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-gold">Add Member</button>
            <a href="{{ route('admin.team.index') }}" class="btn-outline-gold">Cancel</a>
        </div>
    </form>
</x-layouts.admin>
