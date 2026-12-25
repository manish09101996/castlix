<x-layouts.app
    :title="$page?->meta_title ?: 'About Us — CASTLIX Pune Casting & Production Agency'"
    :metaDescription="$page?->meta_description ?: 'Learn about CASTLIX in Pimple Saudagar, Pune — connecting actors, models, and child artists with leading Indian filmmakers and commercial brands.'"
>
    <section class="bg-navy-dark py-16 lg:py-24 border-b border-gold-primary/15">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">
                {{ $page?->eyebrow_text ?? 'Our Story & Vision' }}
            </p>
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-cream-light">
                {{ $page?->page_title ?? 'Where Extraordinary Faces Meet Iconic Productions' }}
            </h1>
            <p class="mt-5 text-base text-cream-light/75 max-w-2xl mx-auto leading-relaxed">
                {{ $page?->subtitle ?? 'Headquartered in Pimple Saudagar, Pune with talent hubs across 8 major Indian cities, CASTLIX bridges emerging performers and seasoned screen artists with leading filmmakers, OTT platforms, and luxury fashion houses.' }}
            </p>
        </div>
    </section>

    <section class="bg-cream-light text-charcoal-text py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="overflow-hidden rounded-3xl shadow-xl">
                <img src="{{ $page?->section_1_image_url ?? 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1000&q=85' }}"
                     alt="{{ $page?->section_1_title ?? 'CASTLIX Production Studio' }}"
                     class="h-96 w-full object-cover">
            </div>
            <div class="space-y-5">
                <h2 class="font-serif text-3xl font-semibold">
                    {{ $page?->section_1_title ?? 'Digital Precision. Boutique Representation.' }}
                </h2>
                <p class="text-sm sm:text-base text-charcoal-text/80 leading-relaxed whitespace-pre-line">
                    {{ $page?->section_1_body ?? 'Traditional casting slows down creative teams. CASTLIX combines curated artist scouting, verified high-resolution portfolios, and real-time digital shortlisting so casting directors can discover the exact face, age profile, language fluency, and city availability in seconds.' }}
                </p>

                @if($page?->section_2_title || $page?->section_2_body)
                    <div class="pt-2">
                        @if($page?->section_2_title)
                            <h3 class="font-serif text-xl font-semibold text-navy-primary">{{ $page->section_2_title }}</h3>
                        @endif
                        @if($page?->section_2_body)
                            <p class="mt-1.5 text-sm text-charcoal-text/75 leading-relaxed whitespace-pre-line">{{ $page->section_2_body }}</p>
                        @endif
                    </div>
                @endif

                @php $stats = $page?->extra_blocks ?? []; @endphp
                <div class="grid grid-cols-3 gap-4 pt-4 border-t border-charcoal-text/15">
                    <div>
                        <p class="font-serif text-3xl font-bold text-navy-primary">{{ $stats['stat_1_value'] ?? '500+' }}</p>
                        <p class="text-xs text-charcoal-text/70">{{ $stats['stat_1_label'] ?? 'Curated Profiles' }}</p>
                    </div>
                    <div>
                        <p class="font-serif text-3xl font-bold text-navy-primary">{{ $stats['stat_2_value'] ?? '8' }}</p>
                        <p class="text-xs text-charcoal-text/70">{{ $stats['stat_2_label'] ?? 'Metro Talent Hubs' }}</p>
                    </div>
                    <div>
                        <p class="font-serif text-3xl font-bold text-navy-primary">{{ $stats['stat_3_value'] ?? '120+' }}</p>
                        <p class="text-xs text-charcoal-text/70">{{ $stats['stat_3_label'] ?? 'Campaigns Cast' }}</p>
                    </div>
                </div>
                <div class="pt-3 flex gap-4">
                    <a href="{{ route('talent.index') }}" class="btn-navy">Explore Directory &rarr;</a>
                    <a href="{{ route('contact') }}" class="rounded-full border border-navy-primary px-6 py-2.5 text-sm font-semibold text-navy-primary hover:bg-navy-primary hover:text-cream-light transition">Get in Touch</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
