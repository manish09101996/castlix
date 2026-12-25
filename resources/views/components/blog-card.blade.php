@props(['blog'])

<article class="group flex flex-col overflow-hidden rounded-2xl border border-gold-primary/20 bg-navy-card shadow-lg transition duration-300 hover:-translate-y-1 hover:border-gold-primary/60">
    <a href="{{ route('blog.show', $blog->slug) }}" class="relative block aspect-video overflow-hidden bg-navy-dark">
        <img src="{{ $blog->featured_image_url }}"
             alt="{{ $blog->title }}"
             loading="lazy"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/70 via-transparent to-transparent"></div>
        <span class="absolute top-3 left-3 rounded-full bg-gold-primary px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-navy-dark shadow">
            {{ $blog->category }}
        </span>
    </a>

    <div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
        <div>
            <p class="text-xs text-cream-light/60">
                {{ $blog->published_at?->format('d M Y') ?? $blog->created_at->format('d M Y') }}
                &bull;
                {{ $blog->read_time_text }}
            </p>
            <h3 class="mt-2 font-serif text-xl font-semibold text-white group-hover:text-gold-primary transition leading-snug">
                <a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
            </h3>
            <p class="mt-2.5 text-sm text-cream-light/70 line-clamp-2 leading-relaxed">
                {{ $blog->excerpt }}
            </p>
        </div>

        <div class="mt-5 pt-4 border-t border-gold-primary/15 flex items-center justify-between">
            <span class="text-xs text-cream-light/55">By {{ $blog->author_name }}</span>
            <a href="{{ route('blog.show', $blog->slug) }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-gold-primary hover:text-gold-hover transition">
                <span>Read More</span>
                <span class="group-hover:translate-x-1 transition">&rarr;</span>
            </a>
        </div>
    </div>
</article>
