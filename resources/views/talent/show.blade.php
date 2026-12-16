<x-layouts.app :title="($talent->meta_title ?: $talent->full_name . ' — CASTLIX Talent')" :metaDescription="$talent->meta_description ?: Str::limit($talent->bio, 155)">
    @php
        $galleryImages = collect([$talent->cover_photo_url])
            ->merge($talent->galleries->pluck('image_url'))
            ->unique()
            ->values();
    @endphp

    <section class="bg-navy-primary py-12"
             x-data="{
                 lightboxOpen: false,
                 bookingOpen: false,
                 activeIndex: 0,
                 images: @js($galleryImages),
                 openLightbox(idx) {
                     this.activeIndex = idx;
                     this.lightboxOpen = true;
                 },
                 next() {
                     this.activeIndex = (this.activeIndex + 1) % this.images.length;
                 },
                 prev() {
                     this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length;
                 }
             }"
             @keydown.escape.window="lightboxOpen = false; bookingOpen = false"
             @keydown.arrow-right.window="if (lightboxOpen) next()"
             @keydown.arrow-left.window="if (lightboxOpen) prev()">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 text-xs text-cream-light/60 flex items-center gap-2">
                <a href="{{ route('talent.index') }}" class="hover:text-gold-primary">Explore Talent</a>
                <span>/</span>
                <span class="text-gold-primary">{{ $talent->full_name }}</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <!-- Left Column: Cover Photo & Gallery -->
                <div class="lg:col-span-5 space-y-4">
                    <div @click="openLightbox(0)"
                         class="group relative cursor-pointer overflow-hidden rounded-3xl border border-gold-primary/25 bg-navy-dark aspect-[3/4] shadow-2xl">
                        <img src="{{ $talent->cover_photo_url }}" alt="{{ $talent->full_name }}"
                             class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                        <span class="absolute bottom-4 right-4 rounded-full bg-navy-dark/80 px-3 py-1 text-[11px] text-gold-primary border border-gold-primary/35">
                            Click to Expand
                        </span>
                    </div>

                    @if($galleryImages->count() > 1)
                        <div class="grid grid-cols-4 gap-3">
                            @foreach($galleryImages as $idx => $imgUrl)
                                <button type="button" @click="openLightbox({{ $idx }})"
                                        class="overflow-hidden rounded-xl border border-gold-primary/20 aspect-square hover:border-gold-primary transition">
                                    <img src="{{ $imgUrl }}" alt="{{ $talent->full_name }} photo {{ $idx + 1 }}"
                                         class="h-full w-full object-cover object-top">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Right Column: Stats, Bio, Skills, Actions & Showreel -->
                <div class="lg:col-span-7 space-y-8">
                    <div class="border-b border-gold-primary/15 pb-6">
                        <span class="inline-block rounded-full border border-gold-primary/40 bg-navy-card px-3.5 py-1 text-xs font-semibold uppercase tracking-widest text-gold-primary">
                            {{ $talent->category_label }}
                        </span>
                        <h1 class="mt-3 font-serif text-4xl sm:text-5xl font-semibold text-cream-light">
                            {{ $talent->full_name }}
                        </h1>
                        <p class="mt-2 text-sm text-cream-light/70">
                            Based in <strong class="text-cream-light">{{ $talent->city?->name ?? 'India' }}</strong> &bull; Available Pan-India &amp; International
                        </p>

                        <!-- Action Buttons -->
                        <div class="mt-6 flex flex-wrap items-center gap-4">
                            <button type="button" @click="bookingOpen = true" class="btn-gold">
                                Book This Talent &rarr;
                            </button>

                            <button type="button"
                                    @click="$store.shortlist.toggle({{ $talent->id }}, '{{ route('shortlist.toggle', $talent->id) }}')"
                                    :class="$store.shortlist.has({{ $talent->id }}) ? 'bg-gold-primary/20 border-gold-primary text-gold-primary' : 'border-cream-light/30 text-cream-light hover:border-gold-primary'"
                                    class="inline-flex items-center gap-2 rounded-full border px-5 py-2.5 text-sm font-medium transition">
                                <svg class="h-4 w-4" :fill="$store.shortlist.has({{ $talent->id }}) ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                <span x-text="$store.shortlist.has({{ $talent->id }}) ? 'Shortlisted' : 'Add to Shortlist'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Vital Stats Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="rounded-2xl border border-gold-primary/15 bg-navy-card p-4">
                            <p class="text-[11px] uppercase tracking-wider text-gold-primary">Age</p>
                            <p class="mt-1 font-serif text-xl text-cream-light">{{ $talent->age }} Years</p>
                        </div>
                        <div class="rounded-2xl border border-gold-primary/15 bg-navy-card p-4">
                            <p class="text-[11px] uppercase tracking-wider text-gold-primary">Height</p>
                            <p class="mt-1 font-serif text-xl text-cream-light">{{ $talent->height ?: 'On Request' }}</p>
                        </div>
                        <div class="rounded-2xl border border-gold-primary/15 bg-navy-card p-4">
                            <p class="text-[11px] uppercase tracking-wider text-gold-primary">Gender</p>
                            <p class="mt-1 font-serif text-xl text-cream-light capitalize">{{ $talent->gender }}</p>
                        </div>
                        <div class="rounded-2xl border border-gold-primary/15 bg-navy-card p-4">
                            <p class="text-[11px] uppercase tracking-wider text-gold-primary">Home Base</p>
                            <p class="mt-1 font-serif text-xl text-cream-light">{{ $talent->city?->name ?? 'Mumbai' }}</p>
                        </div>
                    </div>

                    <!-- Biography -->
                    @if($talent->bio)
                        <div>
                            <h2 class="font-serif text-2xl text-gold-primary">Artist Profile &amp; Experience</h2>
                            <p class="mt-3 text-sm sm:text-base text-cream-light/80 leading-relaxed whitespace-pre-line">{{ $talent->bio }}</p>
                        </div>
                    @endif

                    <!-- Languages & Skills -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @if(!empty($talent->languages))
                            <div>
                                <h3 class="text-xs font-semibold uppercase tracking-widest text-gold-primary mb-3">Languages</h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($talent->languages as $lang)
                                        <span class="rounded-full bg-navy-card border border-gold-primary/20 px-3.5 py-1 text-xs text-cream-light">{{ $lang }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if(!empty($talent->skills))
                            <div>
                                <h3 class="text-xs font-semibold uppercase tracking-widest text-gold-primary mb-3">Special Skills</h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($talent->skills as $skill)
                                        <span class="rounded-full bg-navy-card border border-gold-primary/20 px-3.5 py-1 text-xs text-cream-light">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Intro Video / Showreel Embed -->
                    @if($talent->embed_showreel_url)
                        <div>
                            <h3 class="font-serif text-2xl text-gold-primary mb-3">Showreel &amp; Introduction</h3>
                            <div class="overflow-hidden rounded-2xl border border-gold-primary/25 aspect-video bg-navy-dark">
                                <iframe src="{{ $talent->embed_showreel_url }}"
                                        class="h-full w-full"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen></iframe>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Related Talent -->
            @if($relatedTalents->count())
                <div class="mt-16 pt-12 border-t border-gold-primary/15">
                    <h2 class="font-serif text-3xl text-cream-light mb-6">Similar Talent</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($relatedTalents as $related)
                            <x-talent-card :talent="$related" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Lightbox Modal -->
        <div x-show="lightboxOpen" x-transition.opacity x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-navy-dark/95 p-4">
            <button type="button" @click="lightboxOpen = false"
                    class="absolute top-6 right-6 text-3xl text-cream-light/80 hover:text-gold-primary">&times;</button>

            <button type="button" @click="prev()" x-show="images.length > 1"
                    class="absolute left-4 sm:left-8 rounded-full border border-gold-primary/40 bg-navy-card/80 p-3 text-gold-primary hover:bg-gold-primary hover:text-navy-dark transition">
                &larr;
            </button>

            <img :src="images[activeIndex]" alt="{{ $talent->full_name }}"
                 class="max-h-[85vh] max-w-[90vw] rounded-2xl object-contain shadow-2xl border border-gold-primary/25">

            <button type="button" @click="next()" x-show="images.length > 1"
                    class="absolute right-4 sm:right-8 rounded-full border border-gold-primary/40 bg-navy-card/80 p-3 text-gold-primary hover:bg-gold-primary hover:text-navy-dark transition">
                &rarr;
            </button>
        </div>

        <!-- Direct "Book This Talent" Modal -->
        <div x-show="bookingOpen" x-transition.opacity x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-navy-dark/80 backdrop-blur-sm p-4">
            <div @click.outside="bookingOpen = false"
                 class="w-full max-w-lg rounded-2xl border border-gold-primary/30 bg-navy-card p-6 sm:p-8 shadow-2xl">
                <div class="flex items-center justify-between border-b border-gold-primary/15 pb-3">
                    <div>
                        <p class="text-[11px] uppercase tracking-widest text-gold-primary">Direct Booking Desk</p>
                        <h3 class="font-serif text-2xl text-cream-light">Book {{ $talent->full_name }}</h3>
                    </div>
                    <button type="button" @click="bookingOpen = false" class="text-2xl text-cream-light/60 hover:text-cream-light">&times;</button>
                </div>

                <form method="POST" action="{{ route('contact.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <input type="hidden" name="enquiry_type" value="talent_booking">
                    <input type="hidden" name="talent_profile_id" value="{{ $talent->id }}">

                    <div>
                        <label class="block text-xs font-semibold text-gold-primary mb-1">Your Name / Production House *</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required class="input-luxury">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1">Email *</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1">Phone *</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" required class="input-luxury">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gold-primary mb-1">Shoot Dates, Role &amp; Brief *</label>
                        <textarea name="message" rows="4" required class="input-luxury"
                                  placeholder="Share shoot dates, location, usage rights, or audition details for {{ $talent->full_name }}..."></textarea>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="bookingOpen = false" class="btn-outline-gold !text-xs">Cancel</button>
                        <button type="submit" class="btn-gold !text-xs">Send Booking Request</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
