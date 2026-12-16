<x-layouts.app title="Our Team — CASTLIX">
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
            @php
                $team = [
                    ['name' => 'Aarav Mehra', 'role' => 'Founder & Chief Casting Director', 'city' => 'Mumbai', 'img' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=700&q=80'],
                    ['name' => 'Nandini Kapoor', 'role' => 'Head of Fashion & Model Division', 'city' => 'Mumbai / Delhi', 'img' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=700&q=80'],
                    ['name' => 'Vikramaditya Rao', 'role' => 'Executive Producer — TVCs & OTT', 'city' => 'Bangalore', 'img' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=700&q=80'],
                    ['name' => 'Simran Sethi', 'role' => 'Child Talent & Workshop Lead', 'city' => 'Mumbai', 'img' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=700&q=80'],
                ];
            @endphp
            @foreach($team as $member)
                <div class="overflow-hidden rounded-2xl bg-white shadow-md border border-charcoal-text/10">
                    <img src="{{ $member['img'] }}" alt="{{ $member['name'] }}" class="h-72 w-full object-cover object-top">
                    <div class="p-5">
                        <h3 class="font-serif text-xl font-semibold text-navy-primary">{{ $member['name'] }}</h3>
                        <p class="mt-1 text-xs font-semibold text-gold-hover">{{ $member['role'] }}</p>
                        <p class="mt-2 text-xs text-charcoal-text/60">{{ $member['city'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.app>
