<x-layouts.app :title="$blog->meta_title ?: ($blog->title . ' — CASTLIX Blog')" :metaDescription="$blog->meta_description ?: $blog->excerpt">
    <article class="bg-navy-dark py-12 lg:py-16 border-b border-gold-primary/15">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <div class="mb-6 flex items-center gap-2 text-xs text-cream-light/60">
                <a href="{{ route('home') }}" class="hover:text-gold-primary">Home</a>
                <span>/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-gold-primary">Blog</a>
                <span>/</span>
                <span class="text-gold-primary truncate">{{ $blog->title }}</span>
            </div>

            <!-- Category, Title & Meta -->
            <span class="inline-block rounded-full bg-gold-primary px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-navy-dark">
                {{ $blog->category }}
            </span>

            <h1 class="mt-4 font-serif text-3xl sm:text-5xl font-semibold text-white leading-tight">
                {{ $blog->title }}
            </h1>

            <div class="mt-4 flex flex-wrap items-center gap-4 text-xs sm:text-sm text-cream-light/65">
                <span>By <strong class="text-cream-light">{{ $blog->author_name }}</strong></span>
                <span>&bull;</span>
                <span>{{ $blog->published_at?->format('d F Y') ?? $blog->created_at->format('d F Y') }}</span>
                <span>&bull;</span>
                <span>{{ $blog->read_time_text }}</span>
            </div>

            <!-- Featured Image -->
            <div class="mt-8 overflow-hidden rounded-3xl border border-gold-primary/25 bg-navy-card shadow-2xl aspect-video">
                <img src="{{ $blog->featured_image_url }}" alt="{{ $blog->title }}" class="h-full w-full object-cover">
            </div>

            <!-- Rich Formatted Article Body -->
            <div class="mt-10 rounded-3xl border border-gold-primary/15 bg-navy-card/70 p-6 sm:p-10 text-cream-light/85 leading-relaxed space-y-5
                        [&_h2]:font-serif [&_h2]:text-2xl [&_h2]:sm:text-3xl [&_h2]:text-gold-primary [&_h2]:font-semibold [&_h2]:pt-3
                        [&_h3]:font-serif [&_h3]:text-xl [&_h3]:sm:text-2xl [&_h3]:text-gold-primary [&_h3]:font-semibold [&_h3]:pt-2
                        [&_p]:text-sm [&_p]:sm:text-base [&_p]:leading-relaxed
                        [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:space-y-2 [&_ol]:list-decimal [&_ol]:pl-6 [&_ol]:space-y-2
                        [&_a]:text-gold-primary [&_a]:underline [&_blockquote]:border-l-2 [&_blockquote]:border-gold-primary [&_blockquote]:pl-4 [&_blockquote]:italic [&_blockquote]:text-cream-light">
                {!! $blog->content !!}
            </div>

            <!-- Share Buttons -->
            @php
                $shareUrl = urlencode(request()->fullUrl());
                $shareTitle = urlencode($blog->title);
            @endphp
            <div class="mt-8 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-gold-primary/20 bg-navy-card px-6 py-4"
                 x-data="{ copied: false }">
                <span class="text-xs font-semibold uppercase tracking-widest text-gold-primary">Share Article</span>
                <div class="flex flex-wrap items-center gap-2.5 text-xs">
                    <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener"
                       class="rounded-full border border-gold-primary/35 px-4 py-1.5 text-cream-light hover:bg-gold-primary hover:text-navy-dark transition">
                        WhatsApp
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&url={{ $shareUrl }}" target="_blank" rel="noopener"
                       class="rounded-full border border-gold-primary/35 px-4 py-1.5 text-cream-light hover:bg-gold-primary hover:text-navy-dark transition">
                        X / Twitter
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener"
                       class="rounded-full border border-gold-primary/35 px-4 py-1.5 text-cream-light hover:bg-gold-primary hover:text-navy-dark transition">
                        LinkedIn
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"
                       class="rounded-full border border-gold-primary/35 px-4 py-1.5 text-cream-light hover:bg-gold-primary hover:text-navy-dark transition">
                        Facebook
                    </a>
                    <button type="button"
                            @click="navigator.clipboard?.writeText('{{ request()->fullUrl() }}'); copied = true; setTimeout(() => copied = false, 2000)"
                            class="rounded-full border border-gold-primary/50 bg-navy-dark px-4 py-1.5 text-gold-primary hover:bg-gold-primary hover:text-navy-dark transition">
                        <span x-text="copied ? 'Link Copied!' : 'Copy Link'">Copy Link</span>
                    </button>
                </div>
            </div>
        </div>
    </article>

    <!-- 3 Related Articles -->
    @if($relatedBlogs->isNotEmpty())
        <section class="bg-navy-primary py-14 lg:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-white">Related Articles</h2>
                    <a href="{{ route('blog.index') }}" class="text-xs font-semibold text-gold-primary hover:underline">View All Articles &rarr;</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($relatedBlogs as $related)
                        <x-blog-card :blog="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
