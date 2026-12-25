<x-layouts.app
    title="Open Casting Calls in Pune & India — CASTLIX"
    metaDescription="Browse and apply to active Pune and pan-India casting calls for OTT web series, TV commercials, feature films, and brand shoots on CASTLIX."
>
    <section class="bg-navy-dark border-b border-gold-primary/15 py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">Live Auditions</p>
            <h1 class="mt-2 font-serif text-4xl sm:text-5xl font-semibold text-cream-light">Open Casting Calls</h1>
            <p class="mt-3 text-sm sm:text-base text-cream-light/75 max-w-2xl">
                Apply directly for active feature films, OTT web series, television commercials, print campaigns, and music videos.
            </p>

            <!-- Filter Bar -->
            <form method="GET" action="{{ route('casting-calls.index') }}"
                  class="mt-8 grid grid-cols-1 sm:grid-cols-4 gap-4 rounded-2xl border border-gold-primary/20 bg-navy-card p-4">
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search role or title..." class="input-luxury">
                <select name="category" class="input-luxury">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                <select name="city_id" class="input-luxury">
                    <option value="">All Cities</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" @selected((string) ($filters['city_id'] ?? '') === (string) $city->id)>{{ $city->name }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="btn-gold flex-1 !text-xs">Filter</button>
                    <a href="{{ route('casting-calls.index') }}" class="rounded-full border border-cream-light/25 px-4 py-2 text-xs flex items-center text-cream-light/80 hover:border-gold-primary">Reset</a>
                </div>
            </form>
        </div>
    </section>

    <section class="bg-cream-light text-charcoal-text py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($castingCalls as $call)
                    <article class="overflow-hidden rounded-2xl bg-white border border-charcoal-text/10 shadow-md flex flex-col">
                        <div class="relative aspect-[16/9] bg-navy-dark overflow-hidden">
                            <img src="{{ $call->banner_image_url }}" alt="{{ $call->title }}" class="h-full w-full object-cover">
                            <span class="absolute top-3 left-3 rounded-full bg-navy-dark/85 px-3 py-1 text-[10px] font-semibold uppercase tracking-widest text-gold-primary">
                                {{ $call->category }}
                            </span>
                            <span class="absolute top-3 right-3 rounded-full bg-emerald-600 px-3 py-1 text-[10px] font-semibold uppercase text-white">
                                {{ ucfirst($call->status) }}
                            </span>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h2 class="font-serif text-2xl font-semibold text-navy-primary">{{ $call->title }}</h2>
                                <p class="mt-2 text-xs font-semibold text-gold-hover">
                                    {{ $call->city?->name }} &bull; Age {{ $call->age_range }} &bull; {{ $call->gender_requirement }}
                                </p>
                                <p class="mt-3 text-sm text-charcoal-text/75 line-clamp-3">{{ $call->description }}</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-charcoal-text/10 flex items-center justify-between">
                                <span class="text-xs text-charcoal-text/60">Deadline: {{ $call->audition_deadline->format('d M Y') }}</span>
                                <a href="{{ route('casting-calls.show', $call->slug) }}" class="btn-navy !px-4 !py-2 !text-xs">Apply Now &rarr;</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl bg-white p-12 text-center border border-charcoal-text/10">
                        <h3 class="font-serif text-2xl text-navy-primary">No Matching Casting Calls</h3>
                        <p class="mt-2 text-sm text-charcoal-text/70">Check back soon or clear your search filters.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $castingCalls->links() }}
            </div>
        </div>
    </section>
</x-layouts.app>
