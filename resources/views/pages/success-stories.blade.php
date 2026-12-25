<x-layouts.app
    title="Our Work & Success Stories — CASTLIX Pune"
    metaDescription="Explore brand campaigns, TV commercials, OTT series, and fashion portfolios cast and produced by CASTLIX Pune."
>
    <section class="bg-navy-dark py-16 border-b border-gold-primary/15">
        <div class="mx-auto max-w-4xl px-4 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">Our Work</p>
            <h1 class="mt-3 font-serif text-4xl sm:text-5xl font-semibold text-cream-light">Success Stories &amp; Campaigns</h1>
            <p class="mt-4 text-sm sm:text-base text-cream-light/75">
                Explore feature films, OTT series, luxury fashion shoots, and national television commercials cast and produced with CASTLIX.
            </p>
        </div>
    </section>

    <section class="bg-cream-light text-charcoal-text py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($stories as $story)
                    <article class="overflow-hidden rounded-2xl bg-white shadow-md border border-charcoal-text/10 flex flex-col">
                        <div class="aspect-[16/10] overflow-hidden bg-navy-dark">
                            <img src="{{ $story->cover_image_url }}" alt="{{ $story->title }}" class="h-full w-full object-cover">
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-gold-hover">
                                    <span>{{ $story->category }}</span>
                                    <span class="text-charcoal-text/60">{{ $story->client_brand }}</span>
                                </div>
                                <h2 class="mt-2 font-serif text-2xl font-semibold text-navy-primary">{{ $story->title }}</h2>
                                <p class="mt-3 text-sm text-charcoal-text/75 leading-relaxed">{{ $story->description }}</p>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full text-center text-charcoal-text/70">New production case studies coming soon.</p>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $stories->links() }}
            </div>
        </div>
    </section>
</x-layouts.app>
