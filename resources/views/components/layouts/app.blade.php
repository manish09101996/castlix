@props([
    'title' => null,
    'metaDescription' => null,
])

@php
    $s = $globalSettings ?? [];
    $resolvedTitle = $title ?: ($s['seo_meta_title'] ?? 'CASTLIX — Digital Casting & Modelling Agency in Pune');
    $resolvedMeta = $metaDescription ?: ($s['seo_meta_description'] ?? 'CASTLIX is Pune’s digital casting agency and production studio at Pimple Saudagar, Pune. Book verified actors, models, and child artists across India.');
    $gaId = $s['google_analytics_id'] ?? env('GOOGLE_ANALYTICS_ID');
    $gscVerification = $s['google_site_verification'] ?? env('GOOGLE_SITE_VERIFICATION');

    $canonicalUrl = url()->current();
    if (app()->environment('production')) {
        $parsedCanonical = parse_url($canonicalUrl);
        if (! empty($parsedCanonical['host']) && str_starts_with(strtolower($parsedCanonical['host']), 'www.')) {
            $nonWww = substr($parsedCanonical['host'], 4);
            $canonicalUrl = ($parsedCanonical['scheme'] ?? 'https') . '://' . $nonWww . ($parsedCanonical['path'] ?? '');
        }
    }

    $rawWa = preg_replace('/\D+/', '', $s['whatsapp_number'] ?? '');
    if ($rawWa === '' || $rawWa === '919820012345') {
        $rawWa = '919005004840';
    } elseif (strlen($rawWa) === 10) {
        $rawWa = '91' . $rawWa;
    }
    $waNumber = $rawWa;
    $waMessage = urlencode($s['whatsapp_message'] ?? 'Hello CASTLIX, I would like to enquire about casting and talent.');
    $displayAddress = (! empty($s['address']) && ! str_contains($s['address'], 'Andheri West'))
        ? $s['address']
        : '3rd Floor 308, 21 Vantage, PK Chowk near Life Ville, Pimple Saudagar, Pune';
    $displayEmail = (! empty($s['contact_email']) && $s['contact_email'] !== 'casting@castlix.com')
        ? $s['contact_email']
        : 'contact.castlix@gmail.com';
    $displayPhone = (! empty($s['contact_phone']) && $s['contact_phone'] !== '+91 98200 12345')
        ? $s['contact_phone']
        : '+91 9005004840';
    $telHref = '+' . ltrim(preg_replace('/\D+/', '', $displayPhone), '+');

    $isRealProfileUrl = static function (?string $url): bool {
        if (! $url) {
            return false;
        }
        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
        return $path !== '';
    };

    $socialLinks = [
        'instagram' => $isRealProfileUrl($s['social_instagram'] ?? null) ? $s['social_instagram'] : null,
        'youtube' => $isRealProfileUrl($s['social_youtube'] ?? null) ? $s['social_youtube'] : null,
        'facebook' => $isRealProfileUrl($s['social_facebook'] ?? null) ? $s['social_facebook'] : null,
        'linkedin' => $isRealProfileUrl($s['social_linkedin'] ?? null) ? $s['social_linkedin'] : null,
    ];

    $schemaData = [
        '@context' => 'https://schema.org',
        '@type' => ['LocalBusiness', 'Organization'],
        'name' => 'CASTLIX — Digital Casting & Productions',
        'url' => url('/'),
        'logo' => \App\Models\SiteSetting::getImageUrl('site_logo', asset('images/castlix-logo.png')),
        'telephone' => $displayPhone,
        'email' => $displayEmail,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '3rd Floor 308, 21 Vantage, PK Chowk near Life Ville, Pimple Saudagar',
            'addressLocality' => 'Pune',
            'addressRegion' => 'Maharashtra',
            'postalCode' => '411027',
            'addressCountry' => 'IN',
        ],
        'openingHours' => 'Mo-Sa 10:00-19:30',
        'sameAs' => array_values(array_filter($socialLinks)),
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $resolvedMeta }}">
    @if($gscVerification)
        <meta name="google-site-verification" content="{{ $gscVerification }}">
    @endif

    <title>{{ $resolvedTitle }}</title>
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

    <script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @if($gaId)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $gaId }}');
        </script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        window.__CASTLIX_SHORTLIST_COUNT__ = {{ $globalShortlistCount ?? 0 }};
        window.__CASTLIX_SHORTLIST_IDS__ = @json($globalShortlistIds ?? []);
    </script>
</head>
<body class="min-h-screen flex flex-col bg-navy-primary text-cream-light"
      x-data="{
          mobileMenuOpen: false,
          toast: { show: false, message: '', type: 'success' },
          showToast(message, type = 'success') {
              this.toast = { show: true, message, type };
              setTimeout(() => this.toast.show = false, 3500);
          }
      }"
      @castlix-toast.window="showToast($event.detail.message, $event.detail.type)">

    <!-- Sticky Luxury Dark Header -->
    <header class="sticky top-0 z-40 border-b border-gold-primary/15 bg-navy-primary/95 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 sm:h-20 items-center justify-between gap-2 sm:gap-4">
                <a href="{{ route('home') }}" class="shrink-0 min-w-0">
                    <x-brand-logo />
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-3.5 xl:gap-5 text-xs xl:text-[13px] font-medium text-cream-light/85 whitespace-nowrap">
                    <a href="{{ route('home') }}"
                       class="whitespace-nowrap {{ request()->routeIs('home') ? 'text-gold-primary border-b border-gold-primary pb-1' : 'hover:text-gold-primary transition' }}">
                        Home
                    </a>

                    <a href="{{ route('about') }}"
                       class="whitespace-nowrap {{ request()->routeIs('about') ? 'text-gold-primary border-b border-gold-primary pb-1' : 'hover:text-gold-primary transition' }}">
                        About Us
                    </a>

                    <!-- Explore Talent Dropdown -->
                    <div class="relative shrink-0" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button"
                                @click="open = !open"
                                class="inline-flex items-center gap-1 whitespace-nowrap {{ request()->routeIs('talent.*') ? 'text-gold-primary' : 'hover:text-gold-primary' }} transition">
                            <span>Explore Talent</span>
                            <svg class="h-3.5 w-3.5 opacity-80 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" x-transition x-cloak
                             class="absolute left-0 mt-2 w-56 rounded-2xl border border-gold-primary/20 bg-navy-card p-2 shadow-2xl">
                            <a href="{{ route('talent.index') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">All Talent Directory</a>
                            <a href="{{ route('talent.male-actors') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">Male Actors</a>
                            <a href="{{ route('talent.female-actors') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">Female Actors</a>
                            <a href="{{ route('talent.models') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">All Models</a>
                            <a href="{{ route('talent.male-models') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">Male Models</a>
                            <a href="{{ route('talent.female-models') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">Female Models</a>
                            <a href="{{ route('talent.child-artists') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">Child Artists</a>
                        </div>
                    </div>

                    <!-- Our Services / Productions Dropdown -->
                    <div class="relative shrink-0" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button"
                                @click="open = !open"
                                class="inline-flex items-center gap-1 whitespace-nowrap {{ request()->routeIs('casting-calls.*', 'casting-directors', 'our-team', 'faqs', 'blog.*', 'services.*') ? 'text-gold-primary' : 'hover:text-gold-primary' }} transition">
                            <span>Our Services</span>
                            <svg class="h-3.5 w-3.5 opacity-80 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" x-transition x-cloak
                             class="absolute left-0 mt-2 w-64 rounded-2xl border border-gold-primary/20 bg-navy-card p-2 shadow-2xl">
                            <a href="{{ route('services.modelling-portfolio') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">Modelling Portfolio Shoots (Pune)</a>
                            <a href="{{ route('services.casting-brands') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">Casting for Brands (Pune)</a>
                            <a href="{{ route('services.child-artists') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">Child Artists Casting (Pune)</a>
                            <a href="{{ route('services.actors-models') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">Actors &amp; Models in Pune</a>
                            <div class="my-1.5 border-t border-gold-primary/15"></div>
                            <a href="{{ route('casting-calls.index') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">Open Casting Calls</a>
                            <a href="{{ route('casting-directors') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">For Casting Directors</a>
                            <a href="{{ route('our-team') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">Our Team</a>
                            <a href="{{ route('blog.index') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">Blog</a>
                            <a href="{{ route('faqs') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-cream-light hover:bg-gold-primary/15 hover:text-gold-primary">FAQs</a>
                        </div>
                    </div>

                    <a href="{{ route('success-stories') }}"
                       class="whitespace-nowrap {{ request()->routeIs('success-stories') ? 'text-gold-primary border-b border-gold-primary pb-1' : 'hover:text-gold-primary transition' }}">
                        Our Work
                    </a>

                    <a href="{{ route('casting-calls.index') }}"
                       class="whitespace-nowrap {{ request()->routeIs('casting-calls.*') ? 'text-gold-primary border-b border-gold-primary pb-1' : 'hover:text-gold-primary transition' }}">
                        Casting Calls
                    </a>

                    <a href="{{ route('contact') }}"
                       class="whitespace-nowrap {{ request()->routeIs('contact') ? 'text-gold-primary border-b border-gold-primary pb-1' : 'hover:text-gold-primary transition' }}">
                        Contact
                    </a>
                </nav>

                <!-- Right Actions: Shortlist Heart, Auth, Enquire Now -->
                <div class="hidden lg:flex items-center gap-2.5 shrink-0 whitespace-nowrap">
                    <a href="{{ route('shortlist.index') }}"
                       class="relative inline-flex items-center gap-1.5 rounded-full border border-gold-primary/30 bg-navy-card px-3 py-1.5 text-xs font-medium text-cream-light hover:border-gold-primary transition whitespace-nowrap"
                       title="My Casting Shortlist">
                        <svg class="h-4 w-4 text-gold-primary shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                        <span>Shortlist</span>
                        <span x-text="$store.shortlist.count"
                              class="inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-gold-primary px-1.5 text-[11px] font-bold text-navy-dark">
                            {{ $globalShortlistCount ?? 0 }}
                        </span>
                    </a>

                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                           class="rounded-full border border-cream-light/20 px-3.5 py-1.5 text-xs font-semibold text-cream-light hover:border-gold-primary hover:text-gold-primary transition whitespace-nowrap">
                            {{ auth()->user()->isAdmin() ? 'Admin Panel' : 'Dashboard' }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-xs text-cream-light/65 hover:text-gold-primary transition px-1.5 whitespace-nowrap">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-xs font-medium text-cream-light/85 hover:text-gold-primary transition px-1.5 whitespace-nowrap">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="text-xs font-medium text-gold-primary hover:text-gold-hover transition px-1.5 whitespace-nowrap">
                            Join CASTLIX
                        </a>
                    @endauth

                    <a href="{{ route('contact') }}" class="btn-gold !px-4 !py-2 !text-xs whitespace-nowrap">
                        Enquire Now
                    </a>
                </div>

                <!-- Mobile Controls -->
                <div class="flex lg:hidden items-center gap-2 shrink-0">
                    <a href="{{ route('shortlist.index') }}" class="relative inline-flex items-center rounded-full border border-gold-primary/30 bg-navy-card px-2.5 py-1.5">
                        <svg class="h-4 w-4 text-gold-primary" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                        <span x-text="$store.shortlist.count"
                              class="ml-1 inline-flex h-4 min-w-[16px] items-center justify-center rounded-full bg-gold-primary px-1 text-[10px] font-bold text-navy-dark">
                            {{ $globalShortlistCount ?? 0 }}
                        </span>
                    </a>
                    <button type="button" @click="mobileMenuOpen = true"
                            class="rounded-lg border border-gold-primary/25 bg-navy-card p-2 text-gold-primary hover:border-gold-primary focus:outline-none"
                            aria-label="Open Menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Left-Side Slide-Over Mobile Navigation Drawer -->
    <div x-show="mobileMenuOpen"
         x-cloak
         @keydown.escape.window="mobileMenuOpen = false"
         class="fixed inset-0 z-50 lg:hidden flex">
        <!-- Dark Backdrop -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileMenuOpen = false"
             class="fixed inset-0 bg-navy-dark/80 backdrop-blur-sm"></div>

        <!-- Left Drawer Panel -->
        <aside x-show="mobileMenuOpen"
               x-transition:enter="transition ease-out duration-250 transform"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-200 transform"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full"
               class="relative z-10 flex w-80 max-w-[85vw] flex-col bg-navy-primary border-r border-gold-primary/25 shadow-2xl h-full overflow-y-auto">
            <div class="flex h-16 items-center justify-between px-5 border-b border-gold-primary/15 shrink-0">
                <a href="{{ route('home') }}" @click="mobileMenuOpen = false">
                    <x-brand-logo size="sm" />
                </a>
                <button type="button" @click="mobileMenuOpen = false"
                        class="rounded-lg p-1.5 text-cream-light/70 hover:text-gold-primary text-2xl leading-none"
                        aria-label="Close Menu">&times;</button>
            </div>

            <nav class="flex-1 px-5 py-5 space-y-1.5 text-sm">
                <a href="{{ route('home') }}" @click="mobileMenuOpen = false"
                   class="block rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('home') ? 'bg-gold-primary/15 text-gold-primary' : 'text-cream-light hover:text-gold-primary' }} transition">
                    Home
                </a>

                <a href="{{ route('about') }}" @click="mobileMenuOpen = false"
                   class="block rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('about') ? 'bg-gold-primary/15 text-gold-primary' : 'text-cream-light hover:text-gold-primary' }} transition">
                    About Us
                </a>

                <!-- Explore Talent Accordion (Closed by default) -->
                <div x-data="{ open: false }">
                    <button type="button"
                            @click="open = !open"
                            :aria-expanded="open"
                            class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('talent.*') ? 'bg-gold-primary/15 text-gold-primary' : 'text-cream-light hover:text-gold-primary' }} transition">
                        <span>Explore Talent</span>
                        <svg class="h-4 w-4 shrink-0 transition-transform duration-200"
                             :class="open ? 'rotate-180 text-gold-primary' : 'opacity-80'"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition x-cloak class="mt-1 ml-3 space-y-1 border-l border-gold-primary/25 pl-3">
                        <a href="{{ route('talent.index') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">All Talent Directory</a>
                        <a href="{{ route('talent.male-actors') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">Male Actors</a>
                        <a href="{{ route('talent.female-actors') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">Female Actors</a>
                        <a href="{{ route('talent.models') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">All Models</a>
                        <a href="{{ route('talent.male-models') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">Male Models</a>
                        <a href="{{ route('talent.female-models') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">Female Models</a>
                        <a href="{{ route('talent.child-artists') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">Child Artists</a>
                    </div>
                </div>

                <!-- Our Services Accordion (Closed by default) -->
                <div x-data="{ open: false }">
                    <button type="button"
                            @click="open = !open"
                            :aria-expanded="open"
                            class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('casting-calls.*', 'casting-directors', 'our-team', 'faqs', 'blog.*', 'services.*') ? 'bg-gold-primary/15 text-gold-primary' : 'text-cream-light hover:text-gold-primary' }} transition">
                        <span>Our Services</span>
                        <svg class="h-4 w-4 shrink-0 transition-transform duration-200"
                             :class="open ? 'rotate-180 text-gold-primary' : 'opacity-80'"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition x-cloak class="mt-1 ml-3 space-y-1 border-l border-gold-primary/25 pl-3">
                        <a href="{{ route('services.modelling-portfolio') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">Modelling Portfolio Shoots (Pune)</a>
                        <a href="{{ route('services.casting-brands') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">Casting for Brands (Pune)</a>
                        <a href="{{ route('services.child-artists') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">Child Artists Casting (Pune)</a>
                        <a href="{{ route('services.actors-models') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">Actors &amp; Models in Pune</a>
                        <a href="{{ route('casting-calls.index') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">Open Casting Calls</a>
                        <a href="{{ route('casting-directors') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">For Casting Directors</a>
                        <a href="{{ route('our-team') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">Our Team</a>
                        <a href="{{ route('blog.index') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">Blog</a>
                        <a href="{{ route('faqs') }}" @click="mobileMenuOpen = false" class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-cream-light/85 hover:bg-gold-primary/15 hover:text-gold-primary transition">FAQs</a>
                    </div>
                </div>

                <a href="{{ route('success-stories') }}" @click="mobileMenuOpen = false"
                   class="block rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('success-stories') ? 'bg-gold-primary/15 text-gold-primary' : 'text-cream-light hover:text-gold-primary' }} transition">
                    Our Work
                </a>

                <a href="{{ route('casting-calls.index') }}" @click="mobileMenuOpen = false"
                   class="block rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('casting-calls.*') ? 'bg-gold-primary/15 text-gold-primary' : 'text-cream-light hover:text-gold-primary' }} transition">
                    Casting Calls
                </a>

                <a href="{{ route('contact') }}" @click="mobileMenuOpen = false"
                   class="block rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('contact') ? 'bg-gold-primary/15 text-gold-primary' : 'text-cream-light hover:text-gold-primary' }} transition">
                    Contact
                </a>
            </nav>

            <!-- Bottom Action Buttons (Matching Desktop) -->
            <div class="border-t border-gold-primary/20 p-5 space-y-3.5 shrink-0">
                <div class="flex items-center justify-between gap-3">
                    <a href="{{ route('shortlist.index') }}" @click="mobileMenuOpen = false"
                       class="inline-flex items-center gap-1.5 rounded-full border border-gold-primary/30 bg-navy-card px-3.5 py-1.5 text-xs font-medium text-cream-light hover:border-gold-primary transition">
                        <svg class="h-4 w-4 text-gold-primary shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                        <span>Shortlist</span>
                        <span x-text="$store.shortlist.count"
                              class="inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-gold-primary px-1.5 text-[11px] font-bold text-navy-dark">
                            {{ $globalShortlistCount ?? 0 }}
                        </span>
                    </a>

                    @auth
                        <div class="flex items-center gap-2.5">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" @click="mobileMenuOpen = false"
                               class="rounded-full border border-cream-light/20 px-3 py-1.5 text-xs font-semibold text-cream-light hover:border-gold-primary hover:text-gold-primary transition">
                                {{ auth()->user()->isAdmin() ? 'Admin Panel' : 'Dashboard' }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-xs text-cream-light/65 hover:text-gold-primary transition">Logout</button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center gap-3">
                            <a href="{{ route('login') }}" @click="mobileMenuOpen = false"
                               class="text-xs font-medium text-cream-light/85 hover:text-gold-primary transition">
                                Login
                            </a>
                            <a href="{{ route('register') }}" @click="mobileMenuOpen = false"
                               class="text-xs font-medium text-gold-primary hover:text-gold-hover transition">
                                Join CASTLIX
                            </a>
                        </div>
                    @endauth
                </div>

                <a href="{{ route('contact') }}" @click="mobileMenuOpen = false" class="btn-gold w-full !text-xs">
                    Enquire Now
                </a>
            </div>
        </aside>
    </div>

    <!-- Global Flash Notifications -->
    @if(session('success') || session('error'))
        <div class="mx-auto max-w-7xl w-full px-4 sm:px-6 lg:px-8 pt-4">
            @if(session('success'))
                <div class="rounded-xl border border-gold-primary/40 bg-navy-card px-4 py-3 text-sm text-gold-primary flex items-center justify-between shadow-lg">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl border border-red-400/40 bg-red-950/60 px-4 py-3 text-sm text-red-200 flex items-center justify-between shadow-lg">
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>
    @endif

    <!-- AJAX Toast Notification -->
    <div x-show="toast.show" x-transition x-cloak
         class="fixed bottom-24 right-6 z-50 rounded-full border border-gold-primary/40 bg-navy-dark px-5 py-3 text-xs font-medium text-gold-primary shadow-2xl">
        <span x-text="toast.message"></span>
    </div>

    <!-- Main Page Content -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Floating WhatsApp Chat Widget -->
    <div class="fixed bottom-6 right-6 z-40" x-data="{ open: false }">
        <div x-show="open" x-transition x-cloak
             class="mb-3 w-72 rounded-2xl border border-gold-primary/30 bg-navy-dark p-4 shadow-2xl">
            <div class="flex items-center justify-between border-b border-gold-primary/15 pb-3">
                <div>
                    <p class="font-serif text-sm font-semibold text-gold-primary">CASTLIX Casting Desk</p>
                    <p class="text-[11px] text-cream-light/70">Usually replies in 15 mins</p>
                </div>
                <button @click="open = false" class="text-cream-light/50 hover:text-cream-light">&times;</button>
            </div>
            <p class="mt-3 text-xs text-cream-light/85 leading-relaxed">
                Looking to cast talent, book a portfolio shoot, or ask about an audition? Start a WhatsApp chat with our casting team.
            </p>
            <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}"
               target="_blank" rel="noopener noreferrer"
               class="mt-4 flex w-full items-center justify-center gap-2 rounded-full bg-emerald-500 px-4 py-2.5 text-xs font-semibold text-white hover:bg-emerald-400 transition">
                <span>Chat on WhatsApp</span>
            </a>
        </div>
        <button @click="open = !open"
                class="flex h-14 w-14 items-center justify-center rounded-full bg-emerald-500 text-white shadow-2xl ring-2 ring-gold-primary/50 hover:bg-emerald-400 transition"
                aria-label="WhatsApp Chat">
            <svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.656-3.094-1.344-5.109-4.484-5.266-4.688-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406.016.578.016.188 0 .438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.531-.156.156-.328.328-.141.641.188.313.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.609 1.609.313.156.5.125.688-.078.188-.203.797-.938 1.016-1.25.219-.313.422-.266.703-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/>
            </svg>
        </button>
    </div>

    <!-- Luxury Dark Footer -->
    <footer class="border-t border-gold-primary/20 bg-navy-dark text-cream-light">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 border-b border-gold-primary/15 pb-8">
                <a href="{{ route('home') }}">
                    <x-brand-logo />
                </a>

                <p class="font-serif text-lg tracking-wide text-cream-light/90">
                    {{ $s['footer_tagline'] ?? 'Talent. Vision. Production.' }}
                </p>

                <div class="flex items-center gap-3">
                    @if(!empty($socialLinks['instagram']))
                        <a href="{{ $socialLinks['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"
                           class="flex h-9 w-9 items-center justify-center rounded-full border border-cream-light/25 text-cream-light/80 hover:border-gold-primary hover:text-gold-primary transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect width="20" height="20" x="2" y="2" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
                        </a>
                    @endif
                    @if(!empty($socialLinks['youtube']))
                        <a href="{{ $socialLinks['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"
                           class="flex h-9 w-9 items-center justify-center rounded-full border border-cream-light/25 text-cream-light/80 hover:border-gold-primary hover:text-gold-primary transition">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M10 15l5.19-3L10 9v6zm11.56-7.83c.13.47.22 1.1.28 1.9.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83-.25.9-.83 1.48-1.73 1.73-.47.13-1.33.22-2.65.28-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44-.9-.25-1.48-.83-1.73-1.73-.13-.47-.22-1.1-.28-1.9-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83.25-.9.83-1.48 1.73-1.73.47-.13 1.33-.22 2.65-.28 1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44.9.25 1.48.83 1.73 1.73z"/></svg>
                        </a>
                    @endif
                    @if(!empty($socialLinks['facebook']))
                        <a href="{{ $socialLinks['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"
                           class="flex h-9 w-9 items-center justify-center rounded-full border border-cream-light/25 text-cream-light/80 hover:border-gold-primary hover:text-gold-primary transition">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                        </a>
                    @endif
                    @if(!empty($socialLinks['linkedin']))
                        <a href="{{ $socialLinks['linkedin'] }}" target="_blank" rel="noopener" aria-label="LinkedIn"
                           class="flex h-9 w-9 items-center justify-center rounded-full border border-cream-light/25 text-cream-light/80 hover:border-gold-primary hover:text-gold-primary transition">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                        </a>
                    @endif
                </div>

                <a href="{{ route('contact') }}" class="rounded-full border border-gold-primary/60 px-6 py-2 text-xs font-semibold text-cream-light hover:bg-gold-primary hover:text-navy-dark transition">
                    Contact Us
                </a>
            </div>

            <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-6 text-xs text-cream-light/70">
                <div>
                    <p class="font-semibold uppercase tracking-widest text-gold-primary mb-3">Talent Categories</p>
                    <ul class="space-y-2">
                        <li><a href="{{ route('talent.male-actors') }}" class="hover:text-gold-primary">Male Actors</a></li>
                        <li><a href="{{ route('talent.female-actors') }}" class="hover:text-gold-primary">Female Actors</a></li>
                        <li><a href="{{ route('talent.models') }}" class="hover:text-gold-primary">Fashion Models</a></li>
                        <li><a href="{{ route('talent.child-artists') }}" class="hover:text-gold-primary">Child Artists</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-semibold uppercase tracking-widest text-gold-primary mb-3">Agency</p>
                    <ul class="space-y-2">
                        <li><a href="{{ route('about') }}" class="hover:text-gold-primary">About CASTLIX</a></li>
                        <li><a href="{{ route('our-team') }}" class="hover:text-gold-primary">Our Team</a></li>
                        <li><a href="{{ route('success-stories') }}" class="hover:text-gold-primary">Success Stories</a></li>
                        <li><a href="{{ route('faqs') }}" class="hover:text-gold-primary">FAQs</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-semibold uppercase tracking-widest text-gold-primary mb-3">Productions</p>
                    <ul class="space-y-2">
                        <li><a href="{{ route('casting-calls.index') }}" class="hover:text-gold-primary">Open Casting Calls</a></li>
                        <li><a href="{{ route('casting-directors') }}" class="hover:text-gold-primary">Casting Directors</a></li>
                        <li><a href="{{ route('shortlist.index') }}" class="hover:text-gold-primary">My Shortlist</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-gold-primary">Join CASTLIX</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-semibold uppercase tracking-widest text-gold-primary mb-3">Headquarters</p>
                    <p class="leading-relaxed">
                        {{ $displayAddress }}<br>
                        <a href="mailto:{{ $displayEmail }}" class="hover:text-gold-primary transition">{{ $displayEmail }}</a><br>
                        <a href="tel:{{ $telHref }}" class="hover:text-gold-primary transition">{{ $displayPhone }}</a>
                        &bull;
                        <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank" rel="noopener noreferrer" class="text-gold-primary hover:underline">WhatsApp</a>
                    </p>
                </div>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-gold-primary/10 pt-6 text-[11px] text-cream-light/50">
                <p>&copy; {{ date('Y') }} CASTLIX Digital Casting &amp; Productions. Your talent. Our spotlight.</p>
                <div class="flex gap-5">
                    <a href="{{ route('privacy-policy') }}" class="hover:text-gold-primary">Privacy Policy</a>
                    <a href="{{ route('terms') }}" class="hover:text-gold-primary">Terms &amp; Conditions</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
