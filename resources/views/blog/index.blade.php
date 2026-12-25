<x-layouts.app title="Blog & Insights — CASTLIX" metaDescription="Casting tips, industry news, audition guides and behind-the-scenes stories from CASTLIX.">
    <!-- Header & Search / Category Tabs -->
    <section class="bg-navy-dark border-b border-gold-primary/15 py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">CASTLIX Editorial</p>
                <h1 class="mt-2 font-serif text-4xl sm:text-5xl font-semibold text-white">Latest Blogs &amp; Insights</h1>
                <p class="mt-3 text-sm sm:text-base text-cream-light/70">
                    Casting tips, industry news, audition guides and behind-the-scenes stories.
                </p>
            </div>

            <!-- Category Tabs & Search Bar -->
            <div class="mt-10 flex flex-col lg:flex-row lg:items-center justify-between gap-4 rounded-2xl border border-gold-primary/20 bg-navy-card p-4">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('blog.index', array_filter(['search' => $filters['search'] ?? null])) }}"
                       class="rounded-full px-4 py-2 text-xs font-semibold transition {{ empty($filters['category']) ? 'bg-gold-primary text-navy-dark' : 'border border-gold-primary/25 text-cream-light/80 hover:border-gold-primary' }}">
                        All Articles
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('blog.index', array_filter(['category' => $category, 'search' => $filters['search'] ?? null])) }}"
                           class="rounded-full px-4 py-2 text-xs font-semibold transition {{ ($filters['category'] ?? '') === $category ? 'bg-gold-primary text-navy-dark' : 'border border-gold-primary/25 text-cream-light/80 hover:border-gold-primary' }}">
                            {{ $category }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('blog.index') }}" class="flex items-center gap-2 w-full lg:w-auto">
                    @if(!empty($filters['category']))
                        <input type="hidden" name="category" value="{{ $filters['category'] }}">
                    @endif
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                           placeholder="Search articles..."
                           class="input-luxury lg:w-64">
                    <button type="submit" class="btn-gold !px-4 !py-2.5 !text-xs shrink-0">Search</button>
                    @if(!empty($filters['search']) || !empty($filters['category']))
                        <a href="{{ route('blog.index') }}" class="text-xs text-cream-light/65 hover:text-gold-primary px-2 shrink-0">Reset</a>
                    @endif
                </form>
            </div>
        </div>
    </section>

    <!-- 3-Column Blog Grid -->
    <section class="bg-navy-primary py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($blogs->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($blogs as $blog)
                        <x-blog-card :blog="$blog" />
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $blogs->links() }}
                </div>
            @else
                <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-12 text-center">
                    <h2 class="font-serif text-2xl text-gold-primary">No Matching Articles Found</h2>
                    <p class="mt-2 text-sm text-cream-light/70">Try another keyword or explore all categories.</p>
                    <a href="{{ route('blog.index') }}" class="btn-outline-gold mt-6 !text-xs">View All Articles</a>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
