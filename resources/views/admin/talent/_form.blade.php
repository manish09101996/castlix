@php $t = $talent ?? null; @endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Full Name *</label>
        <input type="text" name="full_name" value="{{ old('full_name', $t?->full_name) }}" required class="input-luxury">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Linked Talent User (Optional)</label>
        <select name="user_id" class="input-luxury">
            <option value="">-- Agency Managed (No User) --</option>
            @foreach($talentUsers as $u)
                <option value="{{ $u->id }}" @selected(old('user_id', $t?->user_id) == $u->id)>{{ $u->name }} ({{ $u->email }})</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Category *</label>
        <select name="category" required class="input-luxury">
            @foreach(\App\Models\TalentProfile::CATEGORIES as $val => $label)
                <option value="{{ $val }}" @selected(old('category', $t?->category) === $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Gender *</label>
        <select name="gender" required class="input-luxury">
            <option value="female" @selected(old('gender', $t?->gender) === 'female')>Female</option>
            <option value="male" @selected(old('gender', $t?->gender) === 'male')>Male</option>
            <option value="other" @selected(old('gender', $t?->gender) === 'other')>Other</option>
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Age *</label>
        <input type="number" name="age" value="{{ old('age', $t?->age) }}" min="1" max="95" required class="input-luxury">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">City *</label>
        @php $defaultCityId = $cities->firstWhere('slug', 'pune')?->id ?? $cities->first()?->id; @endphp
        <select name="city_id" required class="input-luxury">
            @foreach($cities as $city)
                <option value="{{ $city->id }}" @selected(old('city_id', $t?->city_id ?? $defaultCityId) == $city->id)>{{ $city->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Height</label>
        <input type="text" name="height" value="{{ old('height', $t?->height) }}" placeholder="5'9&quot;" class="input-luxury">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Showreel URL</label>
        <input type="url" name="showreel_url" value="{{ old('showreel_url', $t?->showreel_url) }}" class="input-luxury">
    </div>

    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Languages (comma separated)</label>
        <input type="text" name="languages" value="{{ old('languages', implode(', ', $t?->languages ?? [])) }}" class="input-luxury">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Skills (comma separated)</label>
        <input type="text" name="skills" value="{{ old('skills', implode(', ', $t?->skills ?? [])) }}" class="input-luxury">
    </div>
</div>

<div>
    <label class="block text-xs font-semibold text-gold-primary mb-1">Biography</label>
    <textarea name="bio" rows="4" class="input-luxury">{{ old('bio', $t?->bio) }}</textarea>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Upload Cover Photo</label>
        <input type="file" name="cover_photo" accept="image/*" class="text-xs text-cream-light/80">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Or Cover Photo URL</label>
        <input type="url" name="cover_photo_url" value="{{ old('cover_photo_url') }}" placeholder="https://..." class="input-luxury">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Upload Gallery Photos</label>
        <input type="file" name="gallery_photos[]" accept="image/*" multiple class="text-xs text-cream-light/80">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">SEO Meta Title</label>
        <input type="text" name="meta_title" value="{{ old('meta_title', $t?->meta_title) }}" class="input-luxury">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">SEO Meta Description</label>
        <input type="text" name="meta_description" value="{{ old('meta_description', $t?->meta_description) }}" class="input-luxury">
    </div>
</div>

<div class="flex items-center gap-6 pt-2">
    <label class="inline-flex items-center gap-2 text-sm text-cream-light">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $t?->is_published ?? true)) class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
        <span>Published</span>
    </label>
    <label class="inline-flex items-center gap-2 text-sm text-cream-light">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $t?->is_featured ?? false)) class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
        <span>Featured on Homepage</span>
    </label>
</div>
