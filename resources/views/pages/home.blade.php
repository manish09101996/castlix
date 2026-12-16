<x-layouts.app title="CASTLIX — Every Face Has a Story. Every Talent Has a Future.">
    <!-- 1. Cinematic Dark Hero -->
    <section class="relative overflow-hidden bg-navy-dark bg-navy-radial">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-10">
                <div class="lg:col-span-6 space-y-6 z-10">
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">
                        Casting &bull; Creativity &bull; Production
                    </p>
                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-normal leading-[1.12] text-cream-light">
                        Every Face Has a Story.<br>
                        <span class="italic text-gold-primary">Every Talent Has a Future.</span>
                    </h1>
                    <p class="max-w-lg text-base sm:text-lg text-cream-light/75 leading-relaxed">
                        Discover talent. Create possibilities. Produce extraordinary work across feature films, OTT originals, luxury fashion campaigns, and commercials.
                    </p>
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('talent.index') }}" class="btn-gold">
                            <span>Explore Talent</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ route('success-stories') }}" class="btn-outline-gold">
                            <span>Our Work</span>
                            <span class="text-xs">&#9654;</span>
                        </a>
                    </div>
                </div>

                <!-- High-fashion Studio Portrait -->
                <div class="lg:col-span-6 relative">
                    <div class="relative mx-auto max-w-lg overflow-hidden rounded-3xl border border-gold-primary/20 shadow-2xl">
                        <div class="absolute -inset-6 bg-gold-primary/15 blur-3xl rounded-full pointer-events-none"></div>
                        <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=1000&q=85"
                             alt="CASTLIX Luxury Studio Portrait"
                             class="relative h-[440px] sm:h-[500px] w-full object-cover object-top">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-5 left-5 right-5 flex items-center justify-between text-xs text-cream-light/85">
                            <span class="uppercase tracking-[0.2em] text-gold-primary font-semibold">Your talent. Our spotlight.</span>
                            <span class="rounded-full border border-gold-primary/40 bg-navy-dark/70 px-3 py-1">Mumbai &bull; Pan-India</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Light Cream Section: Discover Our Talent -->
    <section class="bg-cream-light text-charcoal-text py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto">
                <div class="flex items-center justify-center gap-4">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-gold-hover/60"></span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-charcoal-text">
                        Discover Our Talent
                    </h2>
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-gold-hover/60"></span>
                </div>
                <p class="mt-3 text-sm sm:text-base text-charcoal-text/75">
                    A world of diverse faces, unique personalities and exceptional talent.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- WOMEN -->
                <a href="{{ route('talent.female-actors') }}"
                   class="group relative h-64 sm:h-72 overflow-hidden rounded-2xl shadow-lg">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=900&q=85"
                         alt="Women Talent at CASTLIX"
                         class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/80 via-navy-dark/15 to-transparent"></div>
                    <div class="absolute bottom-5 right-6 flex items-center gap-2 text-cream-light font-serif text-xl tracking-widest">
                        <span>WOMEN</span>
                        <span class="text-gold-primary group-hover:translate-x-1 transition">&rarr;</span>
                    </div>
                </a>

                <!-- MEN -->
                <a href="{{ route('talent.male-actors') }}"
                   class="group relative h-64 sm:h-72 overflow-hidden rounded-2xl shadow-lg">
                    <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=900&q=85"
                         alt="Men Talent at CASTLIX"
                         class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/80 via-navy-dark/15 to-transparent"></div>
                    <div class="absolute bottom-5 right-6 flex items-center gap-2 text-cream-light font-serif text-xl tracking-widest">
                        <span>MEN</span>
                        <span class="text-gold-primary group-hover:translate-x-1 transition">&rarr;</span>
                    </div>
                </a>

                <!-- KIDS -->
                <a href="{{ route('talent.child-artists') }}"
                   class="group relative h-64 sm:h-72 overflow-hidden rounded-2xl shadow-lg">
                    <img src="https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=900&q=85"
                         alt="Child Artists at CASTLIX"
                         class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/80 via-navy-dark/15 to-transparent"></div>
                    <div class="absolute bottom-5 right-6 flex items-center gap-2 text-cream-light font-serif text-xl tracking-widest">
                        <span>KIDS</span>
                        <span class="text-gold-primary group-hover:translate-x-1 transition">&rarr;</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- 3. Dark Navy Section: Our Services -->
    <section class="bg-navy-primary py-16 lg:py-20 border-y border-gold-primary/15">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7">
                    <div class="text-center lg:text-left">
                        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-cream-light">Our Services</h2>
                        <p class="mt-2 text-sm text-cream-light/70">
                            From casting to production &ndash; we bring your vision to life.
                        </p>
                    </div>

                    <div class="mt-10 grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-gold-primary/20 rounded-2xl border border-gold-primary/15 bg-navy-card/40">
                        <a href="{{ route('casting-calls.index') }}" class="p-6 text-center hover:bg-navy-card transition group">
                            <svg class="mx-auto h-9 w-9 text-gold-primary" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l2-3h14l2 3M3 8v11a2 2 0 002 2h14a2 2 0 002-2V8M3 8h18M9 12v4m6-4v4"/>
                            </svg>
                            <p class="mt-4 text-xs font-medium text-cream-light group-hover:text-gold-primary">Casting<br>(Kids &amp; Adults)</p>
                        </a>

                        <a href="{{ route('talent.models') }}" class="p-6 text-center hover:bg-navy-card transition group">
                            <svg class="mx-auto h-9 w-9 text-gold-primary" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <circle cx="12" cy="13" r="3"/>
                            </svg>
                            <p class="mt-4 text-xs font-medium text-cream-light group-hover:text-gold-primary">Model<br>Portfolios</p>
                        </a>

                        <a href="{{ route('casting-directors') }}" class="p-6 text-center hover:bg-navy-card transition group">
                            <svg class="mx-auto h-9 w-9 text-gold-primary" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                                <rect x="2" y="4" width="20" height="14" rx="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 9l5 3-5 3V9zM8 21h8"/>
                            </svg>
                            <p class="mt-4 text-xs font-medium text-cream-light group-hover:text-gold-primary">Digital<br>Casting</p>
                        </a>

                        <a href="{{ route('success-stories') }}" class="p-6 text-center hover:bg-navy-card transition group">
                            <svg class="mx-auto h-9 w-9 text-gold-primary" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <circle cx="12" cy="9" r="1.5"/>
                                <circle cx="9" cy="13" r="1.5"/>
                                <circle cx="15" cy="13" r="1.5"/>
                            </svg>
                            <p class="mt-4 text-xs font-medium text-cream-light group-hover:text-gold-primary">Productions</p>
                        </a>
                    </div>
                </div>

                <!-- CASTLIX Director's Chair Studio Photo -->
                <div class="lg:col-span-5">
                    <div class="relative overflow-hidden rounded-2xl border border-gold-primary/25 shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1598899134739-24c46f58b8c0?auto=format&fit=crop&w=1000&q=80"
                             alt="CASTLIX Production Studio"
                             class="h-64 sm:h-72 w-full object-cover brightness-75">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/90 via-navy-dark/25 to-transparent"></div>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-6">
                            <div class="rounded-lg border border-gold-primary/60 bg-navy-dark/80 px-6 py-3 backdrop-blur-sm">
                                <span class="font-serif text-xl tracking-[0.22em] text-gold-primary font-semibold">CASTLIX</span>
                                <p class="text-[10px] uppercase tracking-[0.25em] text-cream-light/80 mt-0.5">Studio &amp; Production House</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Light Cream Split Section: Our Work + Artist Showcase + Join CASTLIX -->
    <section class="bg-cream-light text-charcoal-text py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Left Intro -->
                <div class="lg:col-span-3 flex flex-col justify-center">
                    <h2 class="font-serif text-3xl font-semibold text-charcoal-text">Our Work</h2>
                    <p class="mt-3 text-sm text-charcoal-text/75 leading-relaxed">
                        Campaigns, films and featured talent projects we&rsquo;re proud of across India.
                    </p>
                    <div class="mt-5">
                        <a href="{{ route('success-stories') }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-charcoal-text hover:text-gold-hover transition">
                            <span>View Portfolio</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Center 4-Card Artist Showcase -->
                <div class="lg:col-span-6 grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach($featuredTalents as $talent)
                        <a href="{{ route('talent.show', $talent->slug) }}"
                           class="group relative overflow-hidden rounded-xl bg-navy-card shadow-md aspect-[3/4]">
                            <img src="{{ $talent->cover_photo_url }}"
                                 alt="{{ $talent->full_name }}"
                                 class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/90 via-transparent to-transparent"></div>
                            <div class="absolute bottom-2.5 left-2.5 right-2.5">
                                <p class="font-serif text-xs font-semibold text-cream-light truncate">{{ $talent->full_name }}</p>
                                <p class="text-[10px] text-gold-primary truncate">{{ $talent->category_label }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Right Gold Highlighted Join CASTLIX Box -->
                <div class="lg:col-span-3 flex">
                    <div class="w-full rounded-2xl bg-gradient-to-br from-[#E6C996] via-gold-primary to-gold-hover p-7 flex flex-col justify-between text-charcoal-text shadow-xl">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-navy-dark/70">Talent Onboarding</p>
                            <h3 class="mt-2 font-serif text-2xl font-semibold text-navy-dark">Join CASTLIX</h3>
                            <p class="mt-2 text-xs font-medium text-navy-dark/80 leading-relaxed">
                                For Models, Actors, Child Artists &amp; Fresh Faces ready for the spotlight.
                            </p>
                        </div>
                        <div class="mt-6">
                            <a href="{{ route('register') }}" class="btn-navy w-full !text-xs">
                                <span>Register Now</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
