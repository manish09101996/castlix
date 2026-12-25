<x-layouts.app
    :title="$page?->meta_title ?: 'Privacy Policy — CASTLIX Pune'"
    :metaDescription="$page?->meta_description ?: 'Read the privacy policy for CASTLIX Digital Casting & Productions in Pune covering artist profiles, portfolio media, and casting enquiries.'"
>
    <section class="bg-cream-light text-charcoal-text py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-6">
            @if($page?->eyebrow_text)
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-gold-hover">{{ $page->eyebrow_text }}</p>
            @endif
            <h1 class="font-serif text-4xl font-semibold text-navy-primary">{{ $page?->page_title ?? 'Privacy Policy' }}</h1>
            @if($page?->subtitle)
                <p class="text-sm text-charcoal-text/70">{{ $page->subtitle }}</p>
            @endif
            <div class="space-y-4 text-sm text-charcoal-text/85 leading-relaxed">
                @if($page?->section_1_title)
                    <h2 class="font-serif text-xl font-semibold text-navy-primary pt-3">{{ $page->section_1_title }}</h2>
                @endif
                <div class="whitespace-pre-line">{{ $page?->section_1_body ?? 'CASTLIX Digital Casting & Productions respects your privacy.' }}</div>

                @if($page?->section_2_title)
                    <h2 class="font-serif text-xl font-semibold text-navy-primary pt-3">{{ $page->section_2_title }}</h2>
                @endif
                @if($page?->section_2_body)
                    <div class="whitespace-pre-line">{{ $page->section_2_body }}</div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
