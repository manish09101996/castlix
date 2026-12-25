<x-layouts.app
    title="Frequently Asked Questions — CASTLIX Pune"
    metaDescription="Answers to common questions on talent registration, child artist casting, portfolio shoots, and booking artists in Pune with CASTLIX."
>
    <section class="bg-navy-dark py-16 border-b border-gold-primary/15">
        <div class="mx-auto max-w-4xl px-4 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">Help &amp; Guidance</p>
            <h1 class="mt-3 font-serif text-4xl sm:text-5xl font-semibold text-cream-light">Frequently Asked Questions</h1>
            <p class="mt-4 text-sm sm:text-base text-cream-light/75">
                Everything you need to know about registering as talent, child artist safety, and booking artists through CASTLIX.
            </p>
        </div>
    </section>

    <section class="bg-cream-light text-charcoal-text py-16" x-data="{ activeTab: 'talent_models', openId: null }">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-3 mb-10">
                @foreach(\App\Models\Faq::CATEGORIES as $key => $label)
                    <button type="button"
                            @click="activeTab = '{{ $key }}'; openId = null"
                            :class="activeTab === '{{ $key }}' ? 'bg-navy-primary text-gold-primary' : 'bg-white text-charcoal-text border border-charcoal-text/15 hover:border-gold-hover'"
                            class="rounded-full px-5 py-2.5 text-xs font-semibold transition">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            @foreach(\App\Models\Faq::CATEGORIES as $key => $label)
                <div x-show="activeTab === '{{ $key }}'" x-cloak class="space-y-4">
                    @forelse($groupedFaqs->get($key, collect()) as $faq)
                        <div class="rounded-2xl bg-white border border-charcoal-text/10 shadow-sm overflow-hidden">
                            <button type="button"
                                    @click="openId = openId === {{ $faq->id }} ? null : {{ $faq->id }}"
                                    class="flex w-full items-center justify-between px-6 py-4 text-left font-serif text-lg font-medium text-navy-primary hover:bg-cream-light/50 transition">
                                <span>{{ $faq->question }}</span>
                                <span class="ml-4 text-gold-hover text-xl" x-text="openId === {{ $faq->id }} ? '−' : '+'">+</span>
                            </button>
                            <div x-show="openId === {{ $faq->id }}" x-transition x-cloak class="px-6 pb-5 text-sm text-charcoal-text/80 leading-relaxed border-t border-charcoal-text/5 pt-3">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-sm text-charcoal-text/60">No FAQs in this category yet.</p>
                    @endforelse
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.app>
