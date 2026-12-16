<x-layouts.app title="For Casting Directors — CASTLIX">
    <section class="bg-navy-dark py-16 lg:py-24 border-b border-gold-primary/15">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">Built for Filmmakers &amp; Brand Producers</p>
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-cream-light">
                Cast Faster with <span class="italic text-gold-primary">Curated Precision</span>
            </h1>
            <p class="mt-5 text-base text-cream-light/75 max-w-2xl mx-auto">
                Browse {{ $talentCount }}+ verified actors, models, and child artists across India. Filter by age group, city, and category — shortlist your favourites and book auditions in one click.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('talent.index') }}" class="btn-gold">Browse Talent Roster &rarr;</a>
                <a href="{{ route('register') }}" class="btn-outline-gold">Create Casting Director Account</a>
            </div>
        </div>
    </section>

    <section class="bg-cream-light text-charcoal-text py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="rounded-2xl bg-white p-7 shadow-sm border border-charcoal-text/10">
                <span class="text-xs font-bold uppercase tracking-widest text-gold-hover">01 / Smart Filtering</span>
                <h3 class="mt-3 font-serif text-2xl font-semibold">Precision Search</h3>
                <p class="mt-2 text-sm text-charcoal-text/75 leading-relaxed">
                    Narrow down candidates instantly using our dual-range age slider, curated age brackets, multi-city popup selector, and category views.
                </p>
            </div>
            <div class="rounded-2xl bg-white p-7 shadow-sm border border-charcoal-text/10">
                <span class="text-xs font-bold uppercase tracking-widest text-gold-hover">02 / Live Shortlisting</span>
                <h3 class="mt-3 font-serif text-2xl font-semibold">Instant Shortlist Decks</h3>
                <p class="mt-2 text-sm text-charcoal-text/75 leading-relaxed">
                    Heart profiles as you browse — even before signing in — and submit one consolidated booking or audition brief to our coordinators.
                </p>
            </div>
            <div class="rounded-2xl bg-white p-7 shadow-sm border border-charcoal-text/10">
                <span class="text-xs font-bold uppercase tracking-widest text-gold-hover">03 / End-to-End</span>
                <h3 class="mt-3 font-serif text-2xl font-semibold">Self-Tapes &amp; Coordination</h3>
                <p class="mt-2 text-sm text-charcoal-text/75 leading-relaxed">
                    Need custom self-tapes, look tests, or studio space? Our Mumbai and regional casting teams manage scheduling, contracts, and shoot logistics.
                </p>
            </div>
        </div>
    </section>
</x-layouts.app>
