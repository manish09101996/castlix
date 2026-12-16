<x-layouts.admin :heading="'Edit Team Member: ' . $member->name">
    <form method="POST" action="{{ route('admin.team.update', $member) }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5 max-w-3xl">
        @csrf @method('PUT')
        <div class="flex items-center gap-4 pb-4 border-b border-gold-primary/15">
            <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="h-20 w-20 rounded-xl object-cover object-top">
            <p class="text-xs text-cream-light/70">Current portrait preview</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $member->name) }}" required class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Role / Designation *</label>
                <input type="text" name="designation" value="{{ old('designation', $member->designation) }}" required class="input-luxury">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">City</label>
                <input type="text" name="city" value="{{ old('city', $member->city) }}" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order) }}" min="0" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">LinkedIn URL</label>
                <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $member->linkedin_url) }}" class="input-luxury">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Replace Photo</label>
                <input type="file" name="photo" accept="image/*" class="text-xs text-cream-light/80">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Or Photo URL</label>
                <input type="url" name="photo_url" value="{{ old('photo_url') }}" class="input-luxury">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Bio</label>
            <textarea name="bio" rows="3" class="input-luxury">{{ old('bio', $member->bio) }}</textarea>
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-cream-light">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $member->is_active)) class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
            <span>Active on /our-team</span>
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-gold">Update Member</button>
            <a href="{{ route('admin.team.index') }}" class="btn-outline-gold">Back</a>
        </div>
    </form>
</x-layouts.admin>
