@php
    use App\Models\SiteSetting;
    $rawHeroSetting = SiteSetting::getValue('hero_image');
    $heroImage = ($rawHeroSetting && ! str_contains($rawHeroSetting, 'photo-1524504388940-b1c1722653e1'))
        ? SiteSetting::getImageUrl('hero_image', asset('images/hero-collage.jpg'))
        : asset('images/hero-collage.jpg');
    $womenImage = SiteSetting::getImageUrl('discover_women_image', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=900&q=85');
    $menImage = SiteSetting::getImageUrl('discover_men_image', 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=900&q=85');
    $kidsImage = SiteSetting::getImageUrl('discover_kids_image', 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=900&q=85');
    $rawStudioSetting = SiteSetting::getValue('services_studio_image');
    $studioImage = ($rawStudioSetting && ! str_contains($rawStudioSetting, 'photo-1598899134739-24c46f58b8c0'))
        ? SiteSetting::getImageUrl('services_studio_image', asset('images/castlix-studio.jpg'))
        : asset('images/castlix-studio.jpg');
    $s = $settings ?? [];

    $heroTitleLine1 = $s['hero_title'] ?? 'Every Face Has a Story.';
    $heroTitleLine2 = $s['hero_title_highlight'] ?? 'Every Talent Has a Future.';
    $heroTagline = $s['hero_tagline'] ?? 'Where Talent Meets Opportunity.';

    $highlightWord = static function (string $text, string $word): string {
        $escaped = e($text);
        $escapedWord = preg_quote(e($word), '/');

        return preg_replace(
            '/\b(' . $escapedWord . ')\b/',
            '<span class="italic text-gold-primary">$1</span>',
            $escaped,
            1
        ) ?? $escaped;
    };

    $sliderTestimonials = $testimonials ?? collect();
    if ($sliderTestimonials->isEmpty() && empty($hasTestimonialsInDb)) {
        $sliderTestimonials = collect([
            (object) [
                'client_name' => 'Leading Advertising Agency',
                'role_company' => null,
                'quote' => 'CASTLIX made our casting process seamless and professional.',
                'photo_url' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80',
            ],
        ]);
    }
@endphp

<x-layouts.app
    title="CASTLIX — Digital Casting Agency & Portfolio Studio in Pune"
    metaDescription="CASTLIX is Pune's luxury digital casting agency and portfolio studio at Pimple Saudagar. Discover vetted actors, models, and child artists for brands and film."
>
    <!-- 1. Cinematic Dark Hero -->
    <section class="relative overflow-hidden bg-[#06080E]">
        <!-- Subtle warm gold ambient glow behind right typography -->
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_75%_25%,rgba(223,190,136,0.13),transparent_55%)]"></div>

        <!-- Desktop Left Collage / Studio Portrait blending smoothly into dark background on the right -->
        <div class="pointer-events-none hidden lg:block absolute inset-y-0 left-0 w-[52%] xl:w-[50%]">
            <img src="{{ $heroImage }}"
                 alt="CASTLIX Luxury Talent Collage"
                 class="h-full w-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-[#06080E]/15 via-[#06080E]/60 via-65% to-[#06080E]"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#06080E] via-transparent to-[#06080E]/35"></div>
        </div>

        <!-- Mobile / Tablet Full-Bleed Collage Background -->
        <div class="pointer-events-none absolute inset-0 lg:hidden">
            <img src="{{ $heroImage }}"
                 alt="CASTLIX Luxury Talent Collage"
                 class="h-full w-full object-cover object-center opacity-55">
            <div class="absolute inset-0 bg-gradient-to-b from-[#06080E]/70 via-[#06080E]/82 to-[#06080E]"></div>
        </div>

        <!-- Right Side Typography & Glassmorphic Action Cards -->
        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-10 pb-12 sm:pt-14 sm:pb-14 lg:py-20">
            <div class="lg:ml-auto lg:w-[62%] xl:w-[58%]">
                <div class="text-center">
                    <h1 class="font-serif text-[1.7rem] sm:text-5xl xl:text-[3.35rem] font-normal leading-[1.16] tracking-tight text-white">
                        <span class="block">{!! $highlightWord($heroTitleLine1, 'Face') !!}</span>
                        <span class="block mt-1">{!! $highlightWord($heroTitleLine2, 'Future') !!}</span>
                    </h1>
                    <p class="mt-2.5 sm:mt-4 font-serif italic text-base sm:text-2xl text-gold-primary tracking-wide">
                        {{ $heroTagline }}
                    </p>
                </div>

                <!-- 2 Side-by-Side Glassmorphic Cards -->
                <div class="mt-6 sm:mt-10 grid grid-cols-1 sm:grid-cols-2 gap-3.5 sm:gap-5">
                    <!-- Card 1: For Talent -->
                    <div class="group rounded-2xl border border-gold-primary/35 bg-[#0B101D]/80 backdrop-blur-md p-4 sm:p-6 shadow-[0_16px_40px_rgba(0,0,0,0.45)] hover:border-gold-primary/70 transition duration-300 flex items-center gap-3.5 sm:gap-4">
                        <div class="shrink-0 text-gold-primary">
                            <!-- Gold User-with-Star Outline Icon -->
                            <svg class="h-9 w-9 sm:h-11 sm:w-11" fill="none" stroke="currentColor" stroke-width="1.45" viewBox="0 0 24 24">
                                <circle cx="9.5" cy="7" r="3.25" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.25 19.5c0-3.1 2.8-5.25 6.25-5.25 1.15 0 2.22.25 3.12.68" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 12.25l1.05 2.15 2.38.34-1.72 1.67.41 2.37-2.12-1.12-2.12 1.12.41-2.37-1.72-1.67 2.38-.34 1.05-2.15z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 class="font-serif text-lg sm:text-xl font-semibold text-white">For Talent</h2>
                            <p class="mt-1 text-xs text-cream-light/75 leading-relaxed">
                                Create your profile, book a portfolio and explore opportunities.
                            </p>
                            <div class="mt-3.5 sm:mt-4">
                                <a href="{{ route('register') }}"
                                   class="inline-flex items-center gap-1.5 rounded-full bg-gold-primary px-4 py-2 text-xs font-semibold text-navy-dark shadow-md transition hover:bg-gold-hover">
                                    <span>Join CASTLIX</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: For Brands & Casting -->
                    <div class="group rounded-2xl border border-gold-primary/35 bg-[#0B101D]/80 backdrop-blur-md p-4 sm:p-6 shadow-[0_16px_40px_rgba(0,0,0,0.45)] hover:border-gold-primary/70 transition duration-300 flex items-center gap-3.5 sm:gap-4">
                        <div class="shrink-0 text-gold-primary">
                            <!-- Gold Clapperboard Outline Icon -->
                            <svg class="h-9 w-9 sm:h-11 sm:w-11" fill="none" stroke="currentColor" stroke-width="1.45" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 10h16v8.5A1.5 1.5 0 0118.5 20h-13A1.5 1.5 0 014 18.5V10z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 8.5l15.4-4.1a1 1 0 011.22.71l.58 2.15L4 10l-.5-1.5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7.3l2 1.9M13 6l2 1.9" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 class="font-serif text-lg sm:text-xl font-semibold text-white">For Brands &amp; Casting</h2>
                            <p class="mt-1 text-xs text-cream-light/75 leading-relaxed">
                                Discover artists, post casting requirements and plan productions.
                            </p>
                            <div class="mt-3.5 sm:mt-4">
                                <a href="{{ route('contact') }}"
                                   class="inline-flex items-center gap-1.5 rounded-full bg-gold-primary px-4 py-2 text-xs font-semibold text-navy-dark shadow-md transition hover:bg-gold-hover">
                                    <span>Work With Us</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Section Below Hero: "Our Services" Strip -->
    <section class="bg-[#111622] border-y border-gold-primary/25">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-9">
            <div class="flex flex-col lg:flex-row lg:items-center gap-7 lg:gap-8">
                <!-- Left Side Block -->
                <div class="lg:w-64 xl:w-72 shrink-0 text-center lg:text-left">
                    <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-gold-primary">
                        {{ $s['services_heading'] ?? 'Our Services' }}
                    </h2>
                    <p class="mt-1.5 text-xs sm:text-sm text-cream-light/70 leading-relaxed">
                        Comprehensive solutions for talent and brands
                    </p>
                </div>

                @php
                    $serviceStripItems = [
                        ['label' => 'Portfolio Packages', 'route' => route('services.modelling-portfolio'), 'icon' => 'camera'],
                        ['label' => 'Digital Casting', 'route' => route('casting-directors'), 'icon' => 'clapper'],
                        ['label' => 'Talent Discovery', 'route' => route('talent.index'), 'icon' => 'users'],
                        ['label' => 'Production Services', 'route' => route('services.actors-models'), 'icon' => 'play'],
                        ['label' => 'Casting Calls', 'route' => route('casting-calls.index'), 'icon' => 'star'],
                        ['label' => 'Brand Partnerships', 'route' => route('services.casting-brands'), 'icon' => 'handshake'],
                    ];
                @endphp

                <!-- Right Side 6-Item Grid -->
                <div class="flex-1 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-y-6 lg:gap-y-0 lg:divide-x lg:divide-gold-primary/20">
                    @foreach($serviceStripItems as $svc)
                        <a href="{{ $svc['route'] }}"
                           class="group flex flex-col items-center justify-start px-3 py-1 text-center transition">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full border border-gold-primary/60 bg-[#080B13] text-gold-primary shadow-[0_0_16px_rgba(223,190,136,0.12)] group-hover:border-gold-primary group-hover:bg-gold-primary/15 transition duration-200">
                                @if($svc['icon'] === 'camera')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <circle cx="12" cy="13" r="3"/>
                                    </svg>
                                @elseif($svc['icon'] === 'clapper')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 10h16v8a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 014 18v-8z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 8.5l15.4-4.1a1 1 0 011.22.71l.58 2.15L4 10l-.5-1.5z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7.3l2 1.9M13 6l2 1.9" />
                                    </svg>
                                @elseif($svc['icon'] === 'users')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                @elseif($svc['icon'] === 'play')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 9.5l5 2.5-5 2.5V9.5z"/>
                                    </svg>
                                @elseif($svc['icon'] === 'star')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/>
                                    </svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7l3 3-5 5-3-3m5-5l-2.5-1.5a2 2 0 00-2.4.3L8.5 9.5a2 2 0 000 2.8l1.2 1.2m6.3-6.5L18.5 5m-13 5L3 12.5 8 17.5l2.5-2.5m-5-5l2.5-2.5a2 2 0 012.8 0l1.2 1.2"/>
                                    </svg>
                                @endif
                            </span>
                            <span class="mt-2.5 text-xs font-medium text-cream-light/90 group-hover:text-gold-primary transition leading-snug">
                                {{ $svc['label'] }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Light Cream Section: Discover Our Talent -->
    <section class="bg-cream-light text-charcoal-text py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto">
                <div class="flex items-center justify-center gap-4">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-gold-hover/60"></span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-charcoal-text">
                        {{ $s['discover_heading'] ?? 'Discover Our Talent' }}
                    </h2>
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-gold-hover/60"></span>
                </div>
                <p class="mt-3 text-sm sm:text-base text-charcoal-text/75">
                    {{ $s['discover_subtitle'] ?? 'A world of diverse faces, unique personalities and exceptional talent.' }}
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('talent.female-actors') }}"
                   class="group relative h-64 sm:h-72 overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ $womenImage }}"
                         alt="Women Talent at CASTLIX"
                         class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/80 via-navy-dark/15 to-transparent"></div>
                    <div class="absolute bottom-5 right-6 flex items-center gap-2 text-cream-light font-serif text-xl tracking-widest">
                        <span>WOMEN</span>
                        <span class="text-gold-primary group-hover:translate-x-1 transition">&rarr;</span>
                    </div>
                </a>

                <a href="{{ route('talent.male-actors') }}"
                   class="group relative h-64 sm:h-72 overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ $menImage }}"
                         alt="Men Talent at CASTLIX"
                         class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/80 via-navy-dark/15 to-transparent"></div>
                    <div class="absolute bottom-5 right-6 flex items-center gap-2 text-cream-light font-serif text-xl tracking-widest">
                        <span>MEN</span>
                        <span class="text-gold-primary group-hover:translate-x-1 transition">&rarr;</span>
                    </div>
                </a>

                <a href="{{ route('talent.child-artists') }}"
                   class="group relative h-64 sm:h-72 overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ $kidsImage }}"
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

    <!-- 4. Featured Talent & Casting Calls Band (Dark Charcoal / Matte Black) -->
    <section class="relative overflow-hidden bg-[#0D0F10] border-y border-gold-primary/25 py-12 lg:py-14">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_15%_50%,rgba(223,190,136,0.08),transparent_45%),radial-gradient(circle_at_88%_50%,rgba(223,190,136,0.09),transparent_45%)]"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-8">
                <!-- Left Column: Featured Talent -->
                <div class="lg:col-span-3 text-center lg:text-left">
                    <h2 class="font-serif text-3xl font-bold text-white leading-tight">
                        Featured Talent
                    </h2>
                    <p class="mt-2.5 text-xs sm:text-sm text-cream-light/70 leading-relaxed">
                        Discover exceptional talent from our growing community.
                    </p>
                    <div class="mt-5">
                        <a href="{{ route('talent.index') }}" class="btn-outline-gold !px-5 !py-2 !text-xs">
                            <span>Explore Talent</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Center Grid: 5 Rounded-Square Portrait Cards -->
                <div class="lg:col-span-6 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 sm:gap-3.5">
                    @foreach($featuredTalents->take(5) as $talent)
                        <a href="{{ route('talent.show', $talent->slug) }}"
                           class="group relative overflow-hidden rounded-xl border border-gold-primary/20 hover:border-gold-primary/75 bg-navy-card shadow-lg aspect-square transition duration-300">
                            <img src="{{ $talent->cover_photo_url }}"
                                 alt="{{ $talent->full_name }}"
                                 class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#07090E]/90 via-transparent to-transparent"></div>
                            <div class="absolute bottom-2 left-2.5 right-2.5">
                                <p class="font-serif text-[11px] font-semibold text-cream-light truncate">{{ $talent->full_name }}</p>
                                <p class="text-[9px] text-gold-primary truncate">{{ $talent->category_label }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Right Column: Casting Calls + Subtle Film Clapperboard Accent -->
                <div class="lg:col-span-3 relative overflow-hidden text-center lg:text-left lg:pl-2 py-2">
                    <!-- Subtle Film Clapperboard Accent on Far Right Edge -->
                    <div class="pointer-events-none hidden sm:block absolute -right-4 top-1/2 -translate-y-1/2 rotate-6 opacity-25 text-gold-primary" aria-hidden="true">
                        <svg class="h-28 w-28" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 10h16v8.5A1.5 1.5 0 0118.5 20h-13A1.5 1.5 0 014 18.5V10z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 8.5l15.4-4.1a1 1 0 011.22.71l.58 2.15L4 10l-.5-1.5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7.3l2 1.9M13 6l2 1.9M7.5 14h9M7.5 17h5" />
                        </svg>
                    </div>

                    <div class="relative z-10">
                        <h2 class="font-serif italic text-3xl font-semibold text-gold-primary leading-tight">
                            Casting Calls
                        </h2>
                        <p class="mt-2.5 text-xs sm:text-sm text-cream-light/70 leading-relaxed max-w-xs mx-auto lg:mx-0">
                            Exciting opportunities for fresh talent.
                        </p>
                        <div class="mt-5">
                            <a href="{{ route('casting-calls.index') }}" class="btn-outline-gold !px-5 !py-2 !text-xs">
                                <span>View Casting Calls</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Studio & Why Choose Us (Warm Cream / Off-White 2-Column Row) -->
    <section class="bg-cream-light text-charcoal-text py-12 lg:py-16 border-t border-gold-hover/15">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-gold-hover/25 bg-[#FAF7F2] p-6 sm:p-8 lg:p-10 shadow-[0_14px_40px_rgba(18,22,31,0.06)]">
                <div class="grid grid-cols-1 lg:grid-cols-2 lg:divide-x lg:divide-gold-hover/25 gap-8 lg:gap-0 items-center">
                    <!-- Column 1: Our Studio -->
                    <div class="lg:pr-10 flex flex-col sm:flex-row items-center gap-6">
                        <div class="sm:w-[45%] text-center sm:text-left">
                            <span class="block w-10 h-0.5 bg-gold-hover mb-3 mx-auto sm:mx-0"></span>
                            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-charcoal-text tracking-tight">
                                Our Studio
                            </h2>
                            <p class="mt-2.5 text-sm text-charcoal-text/75 leading-relaxed">
                                State-of-the-art studio for portfolios, auditions and productions.
                            </p>
                            <div class="mt-5">
                                <a href="{{ route('about') }}"
                                   class="inline-flex items-center gap-2 rounded-full bg-gold-gradient px-6 py-2.5 text-xs font-semibold text-navy-dark shadow-[0_6px_18px_rgba(201,163,99,0.35)] hover:brightness-95 transition duration-200">
                                    <span>Know More</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>

                        <div class="w-full sm:w-[55%]">
                            <div class="group relative overflow-hidden rounded-2xl border border-gold-hover/30 shadow-[0_12px_30px_rgba(18,22,31,0.12)] aspect-[16/10]">
                                <img src="{{ $studioImage }}"
                                     alt="CASTLIX Production Studio"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-navy-dark/30 via-transparent to-transparent"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Why Choose CASTLIX? -->
                    <div class="lg:pl-10 flex flex-col sm:flex-row items-center justify-between gap-6">
                        <div class="flex-1 w-full">
                            <span class="block w-10 h-0.5 bg-gold-hover mb-3 mx-auto sm:mx-0"></span>
                            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-charcoal-text tracking-tight text-center sm:text-left">
                                Why Choose CASTLIX?
                            </h2>

                            @php
                                $whyChoosePoints = [
                                    'Professional & Trusted Platform',
                                    'Equal Focus on Talent & Brands',
                                    'Secure & Transparent Process',
                                    'Premium Production Support',
                                ];
                            @endphp

                            <ul class="mt-4 space-y-2.5 max-w-sm mx-auto sm:mx-0">
                                @foreach($whyChoosePoints as $point)
                                    <li class="flex items-center gap-3 text-sm font-medium text-charcoal-text/85">
                                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-gold-primary/25 text-gold-hover">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- 3D Brushed-Gold Star Trophy -->
                        <div class="shrink-0 flex items-center justify-center">
                            <img src="{{ asset('images/castlix-trophy.jpg') }}"
                                 alt="CASTLIX Excellence Star Trophy"
                                 class="h-36 w-36 sm:h-44 sm:w-44 object-contain mix-blend-multiply select-none">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Testimonials Section: "What Our Clients Say" (Dark Charcoal & Gold) -->
    @if($sliderTestimonials->isNotEmpty())
        <section class="relative overflow-hidden bg-navy-dark border-t border-gold-primary/25 py-16 lg:py-20">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(223,190,136,0.08),transparent_60%)]"></div>

            <div class="relative mx-auto max-w-5xl px-4 sm:px-6 lg:px-8"
                 x-data="{
                     active: 0,
                     total: {{ $sliderTestimonials->count() }},
                     prev() { if (this.total > 1) this.active = (this.active - 1 + this.total) % this.total; },
                     next() { if (this.total > 1) this.active = (this.active + 1) % this.total; }
                 }">
                <div class="text-center max-w-2xl mx-auto">
                    <div class="flex items-center justify-center gap-4">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-gold-primary/50"></span>
                        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-cream-light">
                            What Our Clients Say
                        </h2>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-gold-primary/50"></span>
                    </div>
                </div>

                <!-- Interactive Carousel -->
                <div class="mt-10 relative rounded-3xl border border-gold-primary/25 bg-[#101522]/85 px-5 py-10 sm:px-14 sm:py-12 shadow-[0_20px_60px_rgba(0,0,0,0.55)]">
                    <div class="flex items-center justify-between gap-4 sm:gap-8">
                        <!-- Left Gold Arrow (<) -->
                        <button type="button"
                                @click="prev()"
                                aria-label="Previous Testimonial"
                                class="shrink-0 flex h-10 w-10 sm:h-11 sm:w-11 items-center justify-center rounded-full border border-gold-primary/45 bg-navy-dark text-gold-primary hover:bg-gold-primary hover:text-navy-dark transition">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>

                        <!-- Slides -->
                        <div class="flex-1 min-w-0">
                            @foreach($sliderTestimonials as $index => $item)
                                <div x-show="active === {{ $index }}"
                                     @if($index > 0) x-cloak @endif
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0"
                                     x-transition:enter-end="opacity-100"
                                     class="flex flex-col md:flex-row items-center justify-center gap-6 md:gap-10 text-center md:text-left">
                                    <!-- Quote & Attribution -->
                                    <div class="flex-1 min-w-0 order-2 md:order-1">
                                        <span class="block font-serif text-5xl leading-none text-gold-primary select-none" aria-hidden="true">&ldquo;</span>
                                        <blockquote class="-mt-2 font-serif italic text-lg sm:text-2xl text-cream-light leading-relaxed">
                                            {{ $item->quote }}
                                        </blockquote>
                                        <p class="mt-4 text-xs sm:text-sm font-medium tracking-wide text-gold-primary">
                                            &mdash; {{ $item->client_name }}@if(!empty($item->role_company))<span class="text-cream-light/65">, {{ $item->role_company }}</span>@endif
                                        </p>
                                    </div>

                                    <!-- Circular Client Portrait with Thin Gold Ring Border -->
                                    <div class="shrink-0 order-1 md:order-2">
                                        <div class="rounded-full border-2 border-gold-primary/80 p-1 bg-navy-dark shadow-[0_0_25px_rgba(223,190,136,0.2)]">
                                            <img src="{{ $item->photo_url }}"
                                                 alt="{{ $item->client_name }}"
                                                 class="h-24 w-24 sm:h-28 sm:w-28 rounded-full object-cover object-top">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Right Gold Arrow (>) -->
                        <button type="button"
                                @click="next()"
                                aria-label="Next Testimonial"
                                class="shrink-0 flex h-10 w-10 sm:h-11 sm:w-11 items-center justify-center rounded-full border border-gold-primary/45 bg-navy-dark text-gold-primary hover:bg-gold-primary hover:text-navy-dark transition">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>

                    @if($sliderTestimonials->count() > 1)
                        <div class="mt-8 flex items-center justify-center gap-2">
                            @foreach($sliderTestimonials as $index => $item)
                                <button type="button"
                                        @click="active = {{ $index }}"
                                        :class="active === {{ $index }} ? 'w-6 bg-gold-primary' : 'w-2 bg-gold-primary/30 hover:bg-gold-primary/60'"
                                        class="h-2 rounded-full transition-all duration-300"
                                        aria-label="Go to testimonial {{ $index + 1 }}"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <!-- 7. Our Clients Logo Carousel (Dark Charcoal & Gold, Above Footer) -->
    @php
        $carouselClients = $clients ?? collect();
        if ($carouselClients->isEmpty() && empty($hasClientsInDb)) {
            $carouselClients = collect([
                (object) ['name' => 'Reebok', 'logo_url' => asset('images/clients/reebok.svg'), 'website_url' => null],
                (object) ['name' => 'adidas', 'logo_url' => asset('images/clients/adidas.svg'), 'website_url' => null],
                (object) ['name' => 'SONY', 'logo_url' => asset('images/clients/sony.svg'), 'website_url' => null],
                (object) ['name' => 'VIDEOCON', 'logo_url' => asset('images/clients/videocon.svg'), 'website_url' => null],
                (object) ['name' => 'Tanishq', 'logo_url' => asset('images/clients/tanishq.svg'), 'website_url' => null],
                (object) ['name' => 'Netflix', 'logo_url' => asset('images/clients/netflix.svg'), 'website_url' => null],
            ]);
        }

        $clientsHeading = $s['clients_heading'] ?? 'Our Clients';
        $clientsAutoplay = ($s['clients_autoplay'] ?? '1') === '1';
        $clientsInterval = max(1000, (int) ($s['clients_interval'] ?? 3500));
        $clientsPerView = max(1, min(6, (int) ($s['clients_per_view'] ?? 4)));
    @endphp

    @if($carouselClients->isNotEmpty())
        <section class="relative overflow-hidden bg-[#090C14] border-t border-gold-primary/20 py-14 lg:py-16">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_100%,rgba(223,190,136,0.07),transparent_60%)]"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
                 x-data="{
                     active: 0,
                     total: {{ $carouselClients->count() }},
                     desktopPerView: {{ $clientsPerView }},
                     perView: {{ $clientsPerView }},
                     autoplay: {{ $clientsAutoplay ? 'true' : 'false' }},
                     intervalMs: {{ $clientsInterval }},
                     paused: false,
                     timer: null,
                     touchStartX: 0,
                     updatePerView() {
                         const w = window.innerWidth;
                         if (w >= 1024) {
                             this.perView = Math.min(this.desktopPerView, this.total);
                         } else if (w >= 640) {
                             this.perView = Math.min(3, this.desktopPerView, this.total);
                         } else if (w >= 460) {
                             this.perView = Math.min(2, this.total);
                         } else {
                             this.perView = 1;
                         }
                         if (this.active > this.maxIndex) {
                             this.active = this.maxIndex;
                         }
                     },
                     get maxIndex() {
                         return Math.max(0, this.total - this.perView);
                     },
                     prev() {
                         if (this.maxIndex === 0) return;
                         this.active = this.active <= 0 ? this.maxIndex : this.active - 1;
                     },
                     next() {
                         if (this.maxIndex === 0) return;
                         this.active = this.active >= this.maxIndex ? 0 : this.active + 1;
                     },
                     startAutoplay() {
                         this.stopAutoplay();
                         if (!this.autoplay || this.maxIndex === 0) return;
                         this.timer = setInterval(() => {
                             if (!this.paused) this.next();
                         }, this.intervalMs);
                     },
                     stopAutoplay() {
                         if (this.timer) {
                             clearInterval(this.timer);
                             this.timer = null;
                         }
                     },
                     onTouchStart(e) {
                         this.touchStartX = e.changedTouches[0].screenX;
                     },
                     onTouchEnd(e) {
                         const diff = this.touchStartX - e.changedTouches[0].screenX;
                         if (Math.abs(diff) > 40) {
                             diff > 0 ? this.next() : this.prev();
                         }
                     }
                 }"
                 x-init="updatePerView(); startAutoplay()"
                 @resize.window="updatePerView(); startAutoplay()"
                 @mouseenter="paused = true"
                 @mouseleave="paused = false">

                <!-- Centered Serif Heading -->
                <div class="text-center max-w-2xl mx-auto">
                    <div class="flex items-center justify-center gap-4">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-gold-primary/50"></span>
                        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-cream-light">
                            {{ $clientsHeading }}
                        </h2>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-gold-primary/50"></span>
                    </div>
                </div>

                <!-- Carousel Row with Side Arrows -->
                <div class="mt-9 relative flex items-center gap-2 sm:gap-4">
                    <button type="button"
                            @click="prev()"
                            x-show="maxIndex > 0"
                            aria-label="Previous Client"
                            class="shrink-0 flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-full border border-gold-primary/40 bg-navy-dark/90 text-gold-primary hover:bg-gold-primary hover:text-navy-dark transition">
                        <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <div class="flex-1 overflow-hidden"
                         @touchstart.passive="onTouchStart($event)"
                         @touchend.passive="onTouchEnd($event)">
                        <div class="flex transition-transform duration-500 ease-out"
                             :style="`transform: translateX(-${active * (100 / perView)}%);`">
                            @foreach($carouselClients as $client)
                                <div class="shrink-0 px-2 sm:px-2.5"
                                     :style="`width: ${100 / perView}%;`">
                                    @if(!empty($client->website_url))
                                        <a href="{{ $client->website_url }}"
                                           target="_blank"
                                           rel="noopener"
                                           title="{{ $client->name }}"
                                           class="group flex h-28 sm:h-32 items-center justify-center rounded-2xl border border-gold-primary/30 bg-white/95 px-6 py-5 shadow-[0_10px_28px_rgba(0,0,0,0.35)] transition duration-200 hover:-translate-y-0.5 hover:border-gold-primary">
                                            @if(!empty($client->logo_url))
                                                <img src="{{ $client->logo_url }}"
                                                     alt="{{ $client->name }}"
                                                     loading="lazy"
                                                     class="max-h-14 sm:max-h-16 w-auto max-w-full object-contain transition duration-300 group-hover:scale-105">
                                            @else
                                                <span class="font-serif text-lg font-semibold text-navy-dark">{{ $client->name }}</span>
                                            @endif
                                        </a>
                                    @else
                                        <div class="group flex h-28 sm:h-32 items-center justify-center rounded-2xl border border-gold-primary/30 bg-white/95 px-6 py-5 shadow-[0_10px_28px_rgba(0,0,0,0.35)] transition duration-200 hover:-translate-y-0.5 hover:border-gold-primary">
                                            @if(!empty($client->logo_url))
                                                <img src="{{ $client->logo_url }}"
                                                     alt="{{ $client->name }}"
                                                     loading="lazy"
                                                     class="max-h-14 sm:max-h-16 w-auto max-w-full object-contain transition duration-300 group-hover:scale-105">
                                            @else
                                                <span class="font-serif text-lg font-semibold text-navy-dark">{{ $client->name }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <button type="button"
                            @click="next()"
                            x-show="maxIndex > 0"
                            aria-label="Next Client"
                            class="shrink-0 flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-full border border-gold-primary/40 bg-navy-dark/90 text-gold-primary hover:bg-gold-primary hover:text-navy-dark transition">
                        <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>

                <!-- Pagination Dots -->
                <div x-show="maxIndex > 0" class="mt-7 flex items-center justify-center gap-2">
                    <template x-for="dot in (maxIndex + 1)" :key="dot">
                        <button type="button"
                                @click="active = dot - 1"
                                :class="active === (dot - 1) ? 'w-6 bg-gold-primary' : 'w-2 bg-gold-primary/30 hover:bg-gold-primary/60'"
                                class="h-2 rounded-full transition-all duration-300"
                                :aria-label="`Go to client slide ${dot}`"></button>
                    </template>
                </div>
            </div>
        </section>
    @endif

    <!-- 8. Latest from Our Blog (Dark Charcoal & Champagne Gold, Above Footer) -->
    @if(($latestBlogs ?? collect())->isNotEmpty())
        <section class="relative overflow-hidden bg-[#0B0E17] border-t border-gold-primary/20 py-16 lg:py-20">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(223,190,136,0.08),transparent_60%)]"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto">
                    <div class="flex items-center justify-center gap-4">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-gold-primary/50"></span>
                        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-white">
                            Latest from Our Blog
                        </h2>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-gold-primary/50"></span>
                    </div>
                    <p class="mt-3 text-sm sm:text-base text-cream-light/65">
                        Casting tips, industry news, audition guides and behind-the-scenes stories.
                    </p>
                </div>

                <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($latestBlogs as $blog)
                        <x-blog-card :blog="$blog" />
                    @endforeach
                </div>

                <div class="mt-10 text-center">
                    <a href="{{ route('blog.index') }}" class="btn-outline-gold">
                        <span>View All Articles</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
