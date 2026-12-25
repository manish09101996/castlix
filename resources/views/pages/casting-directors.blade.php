<x-layouts.app
    :title="$page?->meta_title ?: 'For Casting Directors — CASTLIX Pune Talent Agency'"
    :metaDescription="$page?->meta_description ?: 'Cast verified actors, models, and child artists from Pune and pan-India with CASTLIX. Filter by age, city, and category and shortlist in one click.'"
>
    <section class="bg-navy-dark py-16 lg:py-24 border-b border-gold-primary/15">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">
                {{ $page?->eyebrow_text ?? 'Built for Filmmakers & Brand Producers' }}
            </p>
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-cream-light">
                {{ $page?->page_title ?? 'Cast Faster with Curated Precision' }}
            </h1>
            <p class="mt-5 text-base text-cream-light/75 max-w-2xl mx-auto">
                {{ $page?->subtitle ?? "Browse {$talentCount}+ verified actors, models, and child artists across India. Filter by age group, city, and category — shortlist your favourites and book auditions in one click." }}
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('talent.index') }}" class="btn-gold">Browse Talent Roster ({{ $talentCount }}+) &rarr;</a>
                <a href="{{ route('register') }}" class="btn-outline-gold">Create Casting Director Account</a>
            </div>
        </div>
    </section>

    <section class="bg-cream-light text-charcoal-text py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="rounded-2xl bg-white p-8 shadow-sm border border-charcoal-text/10">
                <span class="text-xs font-bold uppercase tracking-widest text-gold-hover">01 / Workflow</span>
                <h2 class="mt-3 font-serif text-2xl font-semibold text-navy-primary">
                    {{ $page?->section_1_title ?? 'Precision Search & Instant Shortlists' }}
                </h2>
                <p class="mt-3 text-sm text-charcoal-text/75 leading-relaxed whitespace-pre-line">
                    {{ $page?->section_1_body ?? 'Narrow down candidates instantly using our dual-range age slider, curated age brackets, multi-city popup selector, and live shortlist decks.' }}
                </p>
            </div>
            <div class="rounded-2xl bg-white p-8 shadow-sm border border-charcoal-text/10">
                <span class="text-xs font-bold uppercase tracking-widest text-gold-hover">02 / Coordination</span>
                <h2 class="mt-3 font-serif text-2xl font-semibold text-navy-primary">
                    {{ $page?->section_2_title ?? 'Self-Tapes, Look Tests & Production Coordination' }}
                </h2>
                <p class="mt-3 text-sm text-charcoal-text/75 leading-relaxed whitespace-pre-line">
                    {{ $page?->section_2_body ?? 'Need custom self-tapes, look tests, or studio space? Our Pune and regional casting teams manage scheduling, contracts, and shoot logistics.' }}
                </p>
            </div>
        </div>
    </section>
</x-layouts.app>
