<x-layouts.app title="Talent Dashboard — CASTLIX">
    <section class="bg-navy-dark border-b border-gold-primary/15 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-gold-primary">Artist Portal</p>
                <h1 class="mt-1 font-serif text-3xl sm:text-4xl font-semibold text-cream-light">Welcome, {{ $user->name }}</h1>
                <p class="mt-1 text-xs text-cream-light/70">
                    Profile Visibility:
                    @if($profile?->is_published)
                        <span class="text-emerald-400 font-semibold">Published on CASTLIX Directory</span>
                    @else
                        <span class="text-gold-primary font-semibold">Draft (Pending Admin Review)</span>
                    @endif
                </p>
            </div>
            @if($profile?->is_published)
                <a href="{{ route('talent.show', $profile->slug) }}" class="btn-outline-gold !text-xs">View Public Profile &rarr;</a>
            @endif
        </div>
    </section>

    <section class="bg-navy-primary py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Portfolio Editor -->
            <div class="lg:col-span-8 space-y-8">
                <form method="POST" action="{{ route('dashboard.talent-profile.update') }}" enctype="multipart/form-data"
                      class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5">
                    @csrf
                    @method('PUT')

                    <h2 class="font-serif text-2xl text-gold-primary">Portfolio &amp; Vital Stats</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1">Stage / Full Name *</label>
                            <input type="text" name="full_name" value="{{ old('full_name', $profile?->full_name ?? $user->name) }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1">Category *</label>
                            <select name="category" class="input-luxury">
                                @foreach(\App\Models\TalentProfile::CATEGORIES as $val => $label)
                                    <option value="{{ $val }}" @selected(old('category', $profile?->category) === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1">Gender *</label>
                            <select name="gender" class="input-luxury">
                                <option value="female" @selected(old('gender', $profile?->gender) === 'female')>Female</option>
                                <option value="male" @selected(old('gender', $profile?->gender) === 'male')>Male</option>
                                <option value="other" @selected(old('gender', $profile?->gender) === 'other')>Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1">Age *</label>
                            <input type="number" name="age" value="{{ old('age', $profile?->age ?? 22) }}" min="1" max="95" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1">City *</label>
                            @php $defaultCityId = $cities->firstWhere('slug', 'pune')?->id ?? $cities->first()?->id; @endphp
                            <select name="city_id" class="input-luxury">
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}" @selected(old('city_id', $profile?->city_id ?? $defaultCityId) == $city->id)>{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1">Height</label>
                            <input type="text" name="height" value="{{ old('height', $profile?->height) }}" placeholder="e.g. 5'8&quot;" class="input-luxury">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1">Languages (comma separated)</label>
                            <input type="text" name="languages" value="{{ old('languages', implode(', ', $profile?->languages ?? [])) }}" placeholder="Hindi, English, Marathi" class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1">Skills (comma separated)</label>
                            <input type="text" name="skills" value="{{ old('skills', implode(', ', $profile?->skills ?? [])) }}" placeholder="Method Acting, Kathak, Martial Arts" class="input-luxury">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gold-primary mb-1">Showreel URL (YouTube / Vimeo)</label>
                        <input type="url" name="showreel_url" value="{{ old('showreel_url', $profile?->showreel_url) }}" placeholder="https://youtube.com/watch?v=..." class="input-luxury">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gold-primary mb-1">Bio &amp; Screen Credits</label>
                        <textarea name="bio" rows="4" class="input-luxury">{{ old('bio', $profile?->bio) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1.5">Cover Headshot</label>
                            <input type="file" name="cover_photo" accept="image/*" class="text-xs text-cream-light/80">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1.5">Add Portfolio Gallery Photos</label>
                            <input type="file" name="gallery_photos[]" accept="image/*" multiple class="text-xs text-cream-light/80">
                        </div>
                    </div>

                    <button type="submit" class="btn-gold">Save Portfolio Changes</button>
                </form>

                <!-- Existing Gallery Photos -->
                @if($profile && $profile->galleries->count())
                    <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6">
                        <h3 class="font-serif text-xl text-gold-primary mb-4">Your Portfolio Gallery</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            @foreach($profile->galleries as $photo)
                                <div class="relative overflow-hidden rounded-xl border border-gold-primary/20">
                                    <img src="{{ $photo->image_url }}" alt="Gallery" class="h-40 w-full object-cover object-top">
                                    <form method="POST" action="{{ route('dashboard.gallery.destroy', $photo) }}" class="absolute top-2 right-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full bg-red-600/90 px-2.5 py-1 text-[10px] font-bold text-white hover:bg-red-500">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Sidebar: Audition Applications & Account Password -->
            <div class="lg:col-span-4 space-y-8">
                <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6">
                    <h3 class="font-serif text-xl text-gold-primary mb-4">Submitted Auditions</h3>
                    <div class="space-y-3">
                        @forelse($applications as $app)
                            <div class="rounded-xl bg-navy-dark/70 p-3.5 border border-gold-primary/15">
                                <p class="font-semibold text-sm text-cream-light">{{ $app->castingCall->title }}</p>
                                <div class="mt-1 flex items-center justify-between text-xs">
                                    <span class="text-cream-light/60">{{ $app->created_at->format('d M Y') }}</span>
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold uppercase
                                        {{ $app->status === 'shortlisted' ? 'bg-emerald-500/20 text-emerald-300' : ($app->status === 'rejected' ? 'bg-red-500/20 text-red-300' : 'bg-gold-primary/20 text-gold-primary') }}">
                                        {{ $app->status }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-cream-light/60">No audition applications submitted yet.</p>
                            <a href="{{ route('casting-calls.index') }}" class="inline-block text-xs text-gold-primary hover:underline">Browse Open Casting Calls &rarr;</a>
                        @endforelse
                    </div>
                </div>

                <!-- Account & Password -->
                <form method="POST" action="{{ route('dashboard.account.update') }}"
                      class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <h3 class="font-serif text-xl text-gold-primary">Account &amp; Password</h3>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">Account Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">Current Password (only to change)</label>
                        <input type="password" name="current_password" class="input-luxury">
                        @error('current_password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">New Password</label>
                        <input type="password" name="password" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="input-luxury">
                    </div>
                    <button type="submit" class="btn-outline-gold w-full !text-xs">Update Account</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
