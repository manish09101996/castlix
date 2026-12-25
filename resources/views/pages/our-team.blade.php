<x-layouts.app
    title="Our Team — CASTLIX Pune Casting & Production Agency"
    metaDescription="Meet the casting directors, talent managers, and studio producers behind CASTLIX in Pimple Saudagar, Pune."
>
    <section class="bg-navy-dark py-16 border-b border-gold-primary/15">
        <div class="mx-auto max-w-4xl px-4 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">Leadership &amp; Scouts</p>
            <h1 class="mt-3 font-serif text-4xl sm:text-5xl font-semibold text-cream-light">The Team Behind the Spotlight</h1>
            <p class="mt-4 text-sm sm:text-base text-cream-light/75">
                Experienced casting directors, talent managers, and commercial producers dedicated to elevating Indian screen &amp; runway talent.
            </p>
        </div>
    </section>

    <section class="bg-cream-light text-charcoal-text py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($members as $member)
                <div class="overflow-hidden rounded-2xl bg-white shadow-md border border-charcoal-text/10 flex flex-col">
                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="h-72 w-full object-cover object-top">
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-serif text-xl font-semibold text-navy-primary">{{ $member->name }}</h3>
                            <p class="mt-1 text-xs font-semibold text-gold-hover">{{ $member->designation }}</p>
                            @if($member->city)
                                <p class="mt-1.5 text-xs text-charcoal-text/60">{{ $member->city }}</p>
                            @endif
                            @if($member->bio)
                                <p class="mt-3 text-xs text-charcoal-text/75 leading-relaxed">{{ $member->bio }}</p>
                            @endif
                        </div>
                        @if($member->linkedin_url)
                            <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener"
                               class="mt-4 inline-block text-xs font-semibold text-navy-primary hover:text-gold-hover">
                                LinkedIn Profile &rarr;
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-sm text-charcoal-text/65">Team profiles will appear here soon.</p>
            @endforelse
        </div>
    </section>
</x-layouts.app>
