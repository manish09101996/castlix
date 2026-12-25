@php
    $shareUrl = urlencode(request()->fullUrl());
    $shareTitle = urlencode($blog->title);
    $authorInitial = strtoupper(mb_substr($blog->author_name ?: 'C', 0, 1));
@endphp

<x-layouts.app :title="$blog->meta_title ?: ($blog->title . ' — CASTLIX Blog')" :metaDescription="$blog->meta_description ?: $blog->excerpt">
    <!-- Reading Progress Bar -->
    <div x-data="{ progress: 0 }"
         @scroll.window="
             const docHeight = document.documentElement.scrollHeight - window.innerHeight;
             progress = docHeight > 0 ? Math.min(100, Math.round((window.scrollY / docHeight) * 100)) : 0;
         "
         class="fixed top-0 left-0 right-0 z-50 h-0.5 bg-transparent pointer-events-none">
        <div class="h-full bg-gold-primary transition-[width] duration-150" :style="`width: ${progress}%`"></div>
    </div>

    <!-- 1. Editorial Split Hero (Above-the-Fold Magazine Layout) -->
    <section class="relative overflow-hidden bg-[#070A12] border-b border-gold-primary/20 py-10 sm:py-14 lg:py-16">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_75%_25%,rgba(223,190,136,0.12),transparent_55%)]"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="mb-7 flex flex-wrap items-center gap-2 text-xs text-cream-light/55">
                <a href="{{ route('home') }}" class="hover:text-gold-primary transition">Home</a>
                <span>/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-gold-primary transition">Blog</a>
                <span>/</span>
                <a href="{{ route('blog.index', ['category' => $blog->category]) }}" class="hover:text-gold-primary transition">{{ $blog->category }}</a>
                <span>/</span>
                <span class="text-gold-primary truncate max-w-xs sm:max-w-md">{{ $blog->title }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <!-- Left Editorial Headline & Meta -->
                <div class="lg:col-span-6 space-y-5">
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('blog.index', ['category' => $blog->category]) }}"
                           class="inline-flex items-center rounded-full bg-gold-primary px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-navy-dark hover:bg-gold-hover transition">
                            {{ $blog->category }}
                        </a>
                        <span class="text-xs font-medium text-cream-light/65">
                            {{ $blog->read_time_text }}
                        </span>
                    </div>

                    <h1 class="font-serif text-3xl sm:text-4xl lg:text-[2.9rem] font-semibold text-white leading-[1.14] tracking-tight">
                        {{ $blog->title }}
                    </h1>

                    <p class="border-l-2 border-gold-primary/70 pl-4 text-sm sm:text-base text-cream-light/80 leading-relaxed">
                        {{ $blog->excerpt }}
                    </p>

                    <!-- Author & Date Strip -->
                    <div class="pt-2 flex flex-wrap items-center justify-between gap-4 border-t border-gold-primary/15">
                        <div class="flex items-center gap-3 pt-2">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full border border-gold-primary/60 bg-navy-card font-serif text-sm font-bold text-gold-primary">
                                {{ $authorInitial }}
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-cream-light">{{ $blog->author_name }}</p>
                                <p class="text-[11px] text-cream-light/55">
                                    Published {{ $blog->published_at?->format('d F Y') ?? $blog->created_at->format('d F Y') }}
                                </p>
                            </div>
                        </div>

                        <a href="#article-body" class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-gold-primary hover:text-gold-hover transition">
                            <span>Read Article</span>
                            <span>&darr;</span>
                        </a>
                    </div>
                </div>

                <!-- Right Framed Featured Image -->
                <div class="lg:col-span-6">
                    <div class="relative overflow-hidden rounded-3xl border border-gold-primary/30 bg-navy-card shadow-[0_24px_65px_rgba(0,0,0,0.65)] aspect-[16/10]">
                        <img src="{{ $blog->featured_image_url }}"
                             alt="{{ $blog->title }}"
                             class="h-full w-full object-cover object-top">
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-navy-dark/55 via-transparent to-transparent"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Main Editorial Body + Sticky Sidebar -->
    <section id="article-body" class="bg-navy-primary py-12 lg:py-16 border-b border-gold-primary/15">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                <!-- Left Main Content Column -->
                <div class="lg:col-span-8 space-y-8">
                    <article class="rounded-3xl border border-gold-primary/20 bg-navy-card/85 p-6 sm:p-10 lg:p-12 shadow-2xl">
                        <div class="text-cream-light/85 leading-[1.85] space-y-5
                                    [&>p:first-of-type]:first-letter:font-serif [&>p:first-of-type]:first-letter:text-5xl [&>p:first-of-type]:first-letter:font-bold [&>p:first-of-type]:first-letter:text-gold-primary [&>p:first-of-type]:first-letter:float-left [&>p:first-of-type]:first-letter:mr-3 [&>p:first-of-type]:first-letter:leading-[0.9]
                                    [&_h2]:font-serif [&_h2]:text-2xl [&_h2]:sm:text-3xl [&_h2]:text-gold-primary [&_h2]:font-semibold [&_h2]:pt-4
                                    [&_h3]:font-serif [&_h3]:text-xl [&_h3]:sm:text-2xl [&_h3]:text-gold-primary [&_h3]:font-semibold [&_h3]:pt-3
                                    [&_p]:text-sm [&_p]:sm:text-base [&_p]:leading-[1.85]
                                    [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:space-y-2.5 [&_ul]:marker:text-gold-primary [&_ol]:list-decimal [&_ol]:pl-6 [&_ol]:space-y-2.5 [&_ol]:marker:text-gold-primary
                                    [&_strong]:text-white [&_strong]:font-semibold
                                    [&_a]:text-gold-primary [&_a]:underline [&_a:hover]:text-gold-hover
                                    [&_blockquote]:rounded-r-2xl [&_blockquote]:border-l-2 [&_blockquote]:border-gold-primary [&_blockquote]:bg-navy-dark/60 [&_blockquote]:px-5 [&_blockquote]:py-4 [&_blockquote]:font-serif [&_blockquote]:italic [&_blockquote]:text-cream-light">
                            {!! $blog->content !!}
                        </div>

                        <!-- Bottom Share & Back Bar -->
                        <div class="mt-10 pt-7 border-t border-gold-primary/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                             x-data="{ copied: false }">
                            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gold-primary hover:text-gold-hover transition">
                                <span>&larr;</span>
                                <span>Back to All Articles</span>
                            </a>

                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="text-cream-light/55 mr-1 font-medium">Share Article:</span>
                                <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener"
                                   class="rounded-full border border-gold-primary/30 bg-navy-dark/70 px-3.5 py-1.5 text-cream-light hover:bg-gold-primary hover:text-navy-dark transition">
                                    WhatsApp
                                </a>
                                <a href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&url={{ $shareUrl }}" target="_blank" rel="noopener"
                                   class="rounded-full border border-gold-primary/30 bg-navy-dark/70 px-3.5 py-1.5 text-cream-light hover:bg-gold-primary hover:text-navy-dark transition">
                                    X
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener"
                                   class="rounded-full border border-gold-primary/30 bg-navy-dark/70 px-3.5 py-1.5 text-cream-light hover:bg-gold-primary hover:text-navy-dark transition">
                                    LinkedIn
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"
                                   class="rounded-full border border-gold-primary/30 bg-navy-dark/70 px-3.5 py-1.5 text-cream-light hover:bg-gold-primary hover:text-navy-dark transition">
                                    Facebook
                                </a>
                                <button type="button"
                                        @click="navigator.clipboard?.writeText('{{ request()->fullUrl() }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                        class="rounded-full border border-gold-primary/50 bg-gold-primary/15 px-3.5 py-1.5 font-semibold text-gold-primary hover:bg-gold-primary hover:text-navy-dark transition">
                                    <span x-text="copied ? 'Copied!' : 'Copy Link'">Copy Link</span>
                                </button>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- Right Sticky Editorial Sidebar -->
                <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                    <!-- Author & Summary Card -->
                    <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 space-y-4">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-gold-primary">Article Details</p>
                        <div class="flex items-center gap-3.5">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-gold-primary/60 bg-navy-dark font-serif text-lg font-bold text-gold-primary">
                                {{ $authorInitial }}
                            </div>
                            <div>
                                <p class="font-serif text-lg font-semibold text-white">{{ $blog->author_name }}</p>
                                <p class="text-xs text-cream-light/60">CASTLIX Editorial &amp; Casting Desk</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 pt-3 border-t border-gold-primary/15 text-xs">
                            <div>
                                <p class="text-cream-light/50">Category</p>
                                <p class="mt-0.5 font-semibold text-gold-primary">{{ $blog->category }}</p>
                            </div>
                            <div>
                                <p class="text-cream-light/50">Reading Time</p>
                                <p class="mt-0.5 font-semibold text-cream-light">{{ $blog->read_time_text }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Gold Highlighted Casting CTA Card -->
                    <div class="rounded-2xl bg-gradient-to-br from-[#E6C996] via-gold-primary to-gold-hover p-6 text-navy-dark shadow-xl space-y-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-navy-dark/70">Your Talent. Our Spotlight.</p>
                        <h3 class="font-serif text-2xl font-bold text-navy-dark leading-snug">
                            Ready for Your Next Big Role?
                        </h3>
                        <p class="text-xs font-medium text-navy-dark/85 leading-relaxed">
                            Create your CASTLIX portfolio, apply to verified casting calls, or explore talent for your upcoming campaign.
                        </p>
                        <div class="flex flex-col gap-2.5 pt-1">
                            <a href="{{ route('casting-calls.index') }}" class="btn-navy w-full !text-xs">
                                View Open Casting Calls &rarr;
                            </a>
                            <a href="{{ route('register') }}"
                               class="inline-flex w-full items-center justify-center rounded-full border border-navy-dark/40 px-4 py-2 text-xs font-semibold text-navy-dark hover:bg-navy-dark hover:text-gold-primary transition">
                                Join CASTLIX
                            </a>
                        </div>
                    </div>

                    <!-- Quick Links to Other Articles -->
                    @if($relatedBlogs->isNotEmpty())
                        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 space-y-4">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-gold-primary">More to Read</p>
                            <div class="space-y-4">
                                @foreach($relatedBlogs as $item)
                                    <a href="{{ route('blog.show', $item->slug) }}" class="group flex items-center gap-3.5">
                                        <img src="{{ $item->featured_image_url }}" alt="{{ $item->title }}"
                                             class="h-14 w-20 shrink-0 rounded-xl object-cover border border-gold-primary/20">
                                        <div class="min-w-0">
                                            <p class="text-[10px] font-semibold uppercase tracking-wider text-gold-primary">{{ $item->category }}</p>
                                            <p class="mt-0.5 font-serif text-sm font-semibold text-cream-light group-hover:text-gold-primary transition line-clamp-2">
                                                {{ $item->title }}
                                            </p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>

    <!-- 3. Related Articles 3-Column Grid -->
    @if($relatedBlogs->isNotEmpty())
        <section class="bg-[#090C14] py-14 lg:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-gold-primary">Keep Reading</p>
                        <h2 class="mt-1 font-serif text-2xl sm:text-3xl font-semibold text-white">Related Articles</h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="btn-outline-gold !px-5 !py-2 !text-xs">View All Articles &rarr;</a>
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
