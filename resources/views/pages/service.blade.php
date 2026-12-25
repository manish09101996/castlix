@php
    $title = $page?->meta_title ?: $defaults['meta_title'];
    $metaDesc = $page?->meta_description ?: $defaults['meta_description'];
    $eyebrow = $page?->eyebrow_text ?: $defaults['eyebrow'];
    $h1 = $page?->page_title ?: $defaults['title'];
    $subtitle = $page?->subtitle ?: $defaults['subtitle'];
    $s1Title = $page?->section_1_title ?: $defaults['section_1_title'];
    $s1Body = $page?->section_1_body ?: $defaults['section_1_body'];
    $s1Image = $page?->section_1_image_url ?: asset('images/castlix-studio.jpg');
    $s2Title = $page?->section_2_title ?: $defaults['section_2_title'];
    $s2Body = $page?->section_2_body ?: $defaults['section_2_body'];
    $highlights = $defaults['highlights'] ?? [];

    $otherServices = collect([
        ['slug' => 'modelling-portfolio-shoots-pune', 'title' => 'Modelling Portfolio Shoots in Pune', 'route' => route('services.modelling-portfolio')],
        ['slug' => 'casting-for-brands-pune', 'title' => 'Casting for Brands in Pune', 'route' => route('services.casting-brands')],
        ['slug' => 'child-artists-pune', 'title' => 'Child Artists Casting in Pune', 'route' => route('services.child-artists')],
        ['slug' => 'actors-and-models-pune', 'title' => 'Actors and Models in Pune', 'route' => route('services.actors-models')],
    ])->reject(fn ($item) => $item['slug'] === $slug);
@endphp

<x-layouts.app :title="$title" :metaDescription="$metaDesc">
    <!-- Hero Banner -->
    <section class="relative overflow-hidden bg-[#070A12] border-b border-gold-primary/20 py-14 sm:py-20">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_75%_25%,rgba(223,190,136,0.12),transparent_55%)]"></div>

        <div class="relative mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">
                {{ $eyebrow }}
            </p>
            <h1 class="mt-4 font-serif text-3xl sm:text-5xl font-semibold text-white leading-tight">
                {{ $h1 }}
            </h1>
            <p class="mt-5 text-sm sm:text-base text-cream-light/75 max-w-2xl mx-auto leading-relaxed">
                {{ $subtitle }}
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ $defaults['cta_route'] }}" class="btn-gold">
                    <span>{{ $defaults['cta_text'] }}</span>
                    <span>&rarr;</span>
                </a>
                <a href="{{ route('contact') }}" class="btn-outline-gold">
                    Visit Our Pimple Saudagar Studio
                </a>
            </div>
        </div>
    </section>

    <!-- Highlights Strip -->
    @if(!empty($highlights))
        <section class="bg-[#101624] border-b border-gold-primary/15 py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($highlights as $item)
                    <div class="flex items-center gap-3 rounded-xl border border-gold-primary/20 bg-navy-dark/70 px-4 py-3 text-xs font-medium text-cream-light">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-gold-primary/20 text-gold-primary">&#10003;</span>
                        <span>{{ $item }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Main Content Section (Warm Cream Contrast Band) -->
    <section class="bg-cream-light text-charcoal-text py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5 overflow-hidden rounded-3xl border border-gold-hover/30 shadow-xl aspect-[4/3]">
                <img src="{{ $s1Image }}" alt="{{ $h1 }}" class="h-full w-full object-cover">
            </div>

            <div class="lg:col-span-7 space-y-6">
                <div>
                    <h2 class="font-serif text-3xl font-semibold text-navy-primary">{{ $s1Title }}</h2>
                    <p class="mt-3 text-sm sm:text-base text-charcoal-text/80 leading-relaxed whitespace-pre-line">{{ $s1Body }}</p>
                </div>

                @if($s2Title || $s2Body)
                    <div class="rounded-2xl bg-white p-6 border border-charcoal-text/10 shadow-sm">
                        @if($s2Title)
                            <h3 class="font-serif text-xl font-semibold text-navy-primary">{{ $s2Title }}</h3>
                        @endif
                        @if($s2Body)
                            <p class="mt-2 text-sm text-charcoal-text/75 leading-relaxed whitespace-pre-line">{{ $s2Body }}</p>
                        @endif
                    </div>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-4 pt-2 border-t border-charcoal-text/15 text-xs text-charcoal-text/75">
                    <span>CASTLIX Studio: 3rd Floor 308, 21 Vantage, PK Chowk near Life Ville, Pimple Saudagar, Pune</span>
                    <a href="https://wa.me/919005004840" target="_blank" rel="noopener" class="font-semibold text-navy-primary hover:text-gold-hover">
                        WhatsApp +91 9005004840 &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Other Pune Services -->
    <section class="bg-navy-primary py-12 border-t border-gold-primary/15">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-2xl font-semibold text-white mb-6">Explore More Pune Services</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($otherServices as $service)
                    <a href="{{ $service['route'] }}"
                       class="group rounded-2xl border border-gold-primary/20 bg-navy-card p-6 hover:border-gold-primary transition">
                        <p class="text-[11px] uppercase tracking-widest text-gold-primary font-semibold">CASTLIX Pune</p>
                        <h3 class="mt-2 font-serif text-xl text-white group-hover:text-gold-primary transition">{{ $service['title'] }}</h3>
                        <span class="mt-3 inline-block text-xs font-semibold text-gold-primary">Learn More &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
