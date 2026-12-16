@props(['talent'])

<article class="group relative overflow-hidden rounded-2xl bg-navy-card border border-gold-primary/15 shadow-lg transition duration-300 hover:-translate-y-1 hover:border-gold-primary/50">
    <a href="{{ route('talent.show', $talent->slug) }}" class="block relative aspect-[3/4] overflow-hidden bg-navy-dark">
        <img src="{{ $talent->cover_photo_url }}"
             alt="{{ $talent->full_name }}"
             loading="lazy"
             class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-navy-dark via-navy-dark/25 to-transparent opacity-85"></div>

        <!-- Category Badge -->
        <span class="absolute top-3 left-3 rounded-full bg-navy-dark/85 backdrop-blur-sm border border-gold-primary/35 px-3 py-1 text-[10px] font-semibold uppercase tracking-wider text-gold-primary">
            {{ $talent->category_label }}
        </span>
    </a>

    <!-- Alpine.js AJAX Heart Shortlist Toggle -->
    <button type="button"
            @click.prevent.stop="$store.shortlist.toggle({{ $talent->id }}, '{{ route('shortlist.toggle', $talent->id) }}')"
            :class="$store.shortlist.has({{ $talent->id }}) ? 'bg-gold-primary text-navy-dark border-gold-primary' : 'bg-navy-dark/80 text-cream-light border-gold-primary/35 hover:border-gold-primary'"
            class="absolute top-3 right-3 flex h-9 w-9 items-center justify-center rounded-full border backdrop-blur-sm transition"
            :title="$store.shortlist.has({{ $talent->id }}) ? 'Remove from Shortlist' : 'Add to Shortlist'"
            aria-label="Toggle Shortlist">
        <svg class="h-4 w-4" :fill="$store.shortlist.has({{ $talent->id }}) ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
        </svg>
    </button>

    <!-- Details Overlay Footer -->
    <a href="{{ route('talent.show', $talent->slug) }}" class="block p-4">
        <div class="flex items-start justify-between gap-2">
            <div>
                <h3 class="font-serif text-lg font-semibold text-cream-light group-hover:text-gold-primary transition">
                    {{ $talent->full_name }}
                </h3>
                <p class="mt-0.5 text-xs text-cream-light/70">
                    {{ $talent->age }} yrs &bull; {{ $talent->city?->name ?? 'India' }}
                </p>
            </div>
            <span class="mt-1 text-xs font-medium text-gold-primary opacity-80 group-hover:translate-x-1 transition">&rarr;</span>
        </div>
    </a>
</article>
