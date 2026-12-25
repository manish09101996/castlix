@php $c = $castingCall ?? null; @endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Casting Call Title *</label>
        <input type="text" name="title" value="{{ old('title', $c?->title) }}" required class="input-luxury">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Category *</label>
        <select name="category" required class="input-luxury">
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category', $c?->category) === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">City *</label>
        @php $defaultCityId = $cities->firstWhere('slug', 'pune')?->id ?? $cities->first()?->id; @endphp
        <select name="city_id" required class="input-luxury">
            @foreach($cities as $city)
                <option value="{{ $city->id }}" @selected(old('city_id', $c?->city_id ?? $defaultCityId) == $city->id)>{{ $city->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Age Range *</label>
        <input type="text" name="age_range" value="{{ old('age_range', $c?->age_range) }}" placeholder="21-28" required class="input-luxury">
    </div>

    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Gender Requirement *</label>
        <input type="text" name="gender_requirement" value="{{ old('gender_requirement', $c?->gender_requirement) }}" placeholder="Female / Any" required class="input-luxury">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Audition Deadline *</label>
        <input type="date" name="audition_deadline" value="{{ old('audition_deadline', $c?->audition_deadline?->format('Y-m-d')) }}" required class="input-luxury">
    </div>

    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Status *</label>
        <select name="status" class="input-luxury">
            <option value="open" @selected(old('status', $c?->status ?? 'open') === 'open')>Open</option>
            <option value="closed" @selected(old('status', $c?->status) === 'closed')>Closed</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Banner Image Upload / URL</label>
        <input type="file" name="banner_image" accept="image/*" class="text-xs text-cream-light/80 mb-2">
        <input type="url" name="banner_image_url" value="{{ old('banner_image_url') }}" placeholder="Or https://..." class="input-luxury">
    </div>
</div>

<div>
    <label class="block text-xs font-semibold text-gold-primary mb-1">Project Description *</label>
    <textarea name="description" rows="4" required class="input-luxury">{{ old('description', $c?->description) }}</textarea>
</div>

<div>
    <label class="block text-xs font-semibold text-gold-primary mb-1">Audition Requirements *</label>
    <textarea name="requirements" rows="3" required class="input-luxury">{{ old('requirements', $c?->requirements) }}</textarea>
</div>
