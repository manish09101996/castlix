<x-layouts.app
    :title="$castingCall->title . ' — CASTLIX Casting Call'"
    :metaDescription="\Illuminate\Support\Str::limit(strip_tags($castingCall->description), 155)"
>
    <section class="bg-navy-dark border-b border-gold-primary/15 py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('casting-calls.index') }}" class="text-xs text-gold-primary hover:underline">&larr; Back to All Casting Calls</a>
            <div class="mt-4 flex flex-wrap items-center gap-3">
                <span class="rounded-full bg-gold-primary px-3.5 py-1 text-xs font-bold text-navy-dark uppercase">{{ $castingCall->category }}</span>
                <span class="rounded-full border border-gold-primary/40 px-3.5 py-1 text-xs text-cream-light">{{ $castingCall->city?->name }}</span>
                <span class="rounded-full border border-emerald-400/50 px-3.5 py-1 text-xs text-emerald-300 uppercase">{{ $castingCall->status }}</span>
            </div>
            <h1 class="mt-4 font-serif text-3xl sm:text-5xl font-semibold text-cream-light">{{ $castingCall->title }}</h1>
            <p class="mt-3 text-sm text-cream-light/70">
                Age Requirement: <strong class="text-cream-light">{{ $castingCall->age_range }}</strong> &bull;
                Gender: <strong class="text-cream-light">{{ $castingCall->gender_requirement }}</strong> &bull;
                Audition Deadline: <strong class="text-gold-primary">{{ $castingCall->audition_deadline->format('d F Y') }}</strong>
            </p>
        </div>
    </section>

    <section class="bg-cream-light text-charcoal-text py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Details -->
            <div class="lg:col-span-6 space-y-6">
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ $castingCall->banner_image_url }}" alt="{{ $castingCall->title }}" class="h-72 w-full object-cover">
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-charcoal-text/10 space-y-4">
                    <h2 class="font-serif text-2xl font-semibold text-navy-primary">Project Brief</h2>
                    <p class="text-sm text-charcoal-text/80 leading-relaxed whitespace-pre-line">{{ $castingCall->description }}</p>

                    <h3 class="font-serif text-xl font-semibold text-navy-primary pt-3">Audition Requirements</h3>
                    <p class="text-sm text-charcoal-text/80 leading-relaxed whitespace-pre-line">{{ $castingCall->requirements }}</p>
                </div>
            </div>

            <!-- Audition Application Form -->
            <div class="lg:col-span-6">
                <form method="POST" action="{{ route('casting-calls.apply', $castingCall->slug) }}"
                      class="rounded-2xl bg-white p-6 sm:p-8 shadow-lg border border-charcoal-text/10 space-y-4">
                    @csrf
                    <h2 class="font-serif text-2xl font-semibold text-navy-primary">Submit Audition Application</h2>
                    <p class="text-xs text-charcoal-text/65">Fill out your profile and share a link to your self-tape or portfolio.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-charcoal-text/70 mb-1">Applicant Full Name *</label>
                            <input type="text" name="applicant_name" value="{{ old('applicant_name', auth()->user()?->name) }}" required class="input-cream">
                            @error('applicant_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-charcoal-text/70 mb-1">Age *</label>
                            <input type="number" name="age" value="{{ old('age', auth()->user()?->talentProfile?->age) }}" min="1" max="99" required class="input-cream">
                            @error('age')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-charcoal-text/70 mb-1">Current City *</label>
                            <input type="text" name="city" value="{{ old('city', auth()->user()?->talentProfile?->city?->name ?? 'Pune') }}" required class="input-cream">
                            @error('city')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-charcoal-text/70 mb-1">Phone / WhatsApp *</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" required class="input-cream">
                            @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-charcoal-text/70 mb-1">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="input-cream">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-charcoal-text/70 mb-1">Portfolio / Instagram / IMDb Link</label>
                        <input type="url" name="portfolio_link" value="{{ old('portfolio_link') }}" placeholder="https://..." class="input-cream">
                        @error('portfolio_link')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-charcoal-text/70 mb-1">Audition Self-Tape / Intro Video URL</label>
                        <input type="url" name="audition_video_url" value="{{ old('audition_video_url') }}" placeholder="https://youtube.com/... or Google Drive link" class="input-cream">
                        @error('audition_video_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-charcoal-text/70 mb-1">Additional Notes</label>
                        <textarea name="notes" rows="3" class="input-cream" placeholder="Languages spoken, availability, recent credits...">{{ old('notes') }}</textarea>
                    </div>

                    @if($castingCall->status === 'open')
                        <button type="submit" class="btn-navy w-full">Submit Application &rarr;</button>
                    @else
                        <div class="rounded-xl bg-charcoal-text/10 py-3 text-center text-xs font-semibold text-charcoal-text/60">
                            Applications Closed
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
