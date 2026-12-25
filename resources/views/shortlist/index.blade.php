<x-layouts.app
    title="My Casting Shortlist — CASTLIX Pune"
    metaDescription="Review your shortlisted actors, models, and child artists on CASTLIX and send one consolidated booking or audition request to our Pune casting team."
>
    <section class="bg-navy-dark border-b border-gold-primary/15 py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">Casting Selection</p>
                <h1 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-cream-light">My Shortlisted Talent</h1>
                <p class="mt-2 text-sm text-cream-light/70">Review your shortlisted artists and submit a consolidated audition or booking request.</p>
            </div>
            <a href="{{ route('talent.index') }}" class="btn-outline-gold !text-xs">+ Add More Talent</a>
        </div>
    </section>

    <section class="bg-navy-primary py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($shortlistedTalents->count())
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                    <!-- Shortlisted Cards -->
                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($shortlistedTalents as $talent)
                            <div class="relative" x-data="{ removed: false }" x-show="!removed" x-transition>
                                <x-talent-card :talent="$talent" />
                                <form method="POST" action="javascript:void(0)" class="mt-2">
                                    <button type="button"
                                            @click="$store.shortlist.toggle({{ $talent->id }}, '{{ route('shortlist.toggle', $talent->id) }}').then(() => removed = true)"
                                            class="w-full rounded-xl border border-red-400/30 bg-navy-card py-2 text-xs font-medium text-red-300 hover:bg-red-950/50 transition">
                                        Remove from Shortlist
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    <!-- Shortlist Booking Request Form -->
                    <div class="lg:col-span-5">
                        <form method="POST" action="{{ route('shortlist.book') }}"
                              class="sticky top-24 rounded-2xl border border-gold-primary/30 bg-navy-card p-6 sm:p-8 shadow-2xl space-y-5">
                            @csrf
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-widest text-gold-primary">Consolidated Request</p>
                                <h2 class="mt-1 font-serif text-2xl text-cream-light">Request Booking / Audition for Shortlisted Talent</h2>
                                <p class="mt-2 text-xs text-cream-light/70">All <span x-text="$store.shortlist.count">{{ $shortlistedTalents->count() }}</span> shortlisted profiles will be attached to this request.</p>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gold-primary mb-1.5">Your Name / Agency *</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required class="input-luxury">
                                @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gold-primary mb-1.5">Email *</label>
                                    <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="input-luxury">
                                    @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gold-primary mb-1.5">Phone / WhatsApp *</label>
                                    <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" required class="input-luxury">
                                    @error('phone')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gold-primary mb-1.5">Project &amp; Audition Details *</label>
                                <textarea name="message" rows="4" required class="input-luxury"
                                          placeholder="Describe the project, shoot schedule, city, and whether you need self-tapes or look tests...">{{ old('message') }}</textarea>
                                @error('message')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                            </div>

                            <button type="submit" class="btn-gold w-full">
                                Submit Shortlist Request &rarr;
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-12 text-center">
                    <h2 class="font-serif text-3xl text-gold-primary">Your Shortlist Is Empty</h2>
                    <p class="mt-2 text-sm text-cream-light/75 max-w-md mx-auto">
                        Explore our actors, models, and child artists and click the heart icon on any profile to build your casting deck.
                    </p>
                    <a href="{{ route('talent.index') }}" class="btn-gold mt-6">Explore Talent Roster &rarr;</a>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
