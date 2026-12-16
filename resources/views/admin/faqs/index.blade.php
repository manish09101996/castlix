<x-layouts.admin heading="FAQs Manager">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.faqs.index') }}"
               class="rounded-full px-4 py-2 text-xs font-semibold transition {{ empty($category) ? 'bg-gold-primary text-navy-dark' : 'border border-gold-primary/25 text-cream-light/80 hover:border-gold-primary' }}">
                All Tabs
            </a>
            @foreach(\App\Models\Faq::CATEGORIES as $key => $label)
                <a href="{{ route('admin.faqs.index', ['category' => $key]) }}"
                   class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $category === $key ? 'bg-gold-primary text-navy-dark' : 'border border-gold-primary/25 text-cream-light/80 hover:border-gold-primary' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        <a href="{{ route('admin.faqs.create') }}" class="btn-gold !text-xs">+ Add FAQ</a>
    </div>

    <div class="space-y-4">
        @forelse($faqs as $faq)
            <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-5 flex flex-col md:flex-row md:items-start justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-gold-primary/15 px-3 py-0.5 text-[10px] font-bold uppercase text-gold-primary">
                            {{ \App\Models\Faq::CATEGORIES[$faq->category] ?? $faq->category }}
                        </span>
                        <span class="text-xs text-cream-light/55">Order #{{ $faq->sort_order }}</span>
                    </div>
                    <h3 class="font-serif text-lg text-cream-light">{{ $faq->question }}</h3>
                    <p class="text-xs text-cream-light/75 leading-relaxed">{{ $faq->answer }}</p>
                </div>
                <div class="flex items-center gap-3 shrink-0 text-xs">
                    <form method="POST" action="{{ route('admin.faqs.toggle-active', $faq) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="rounded-full px-3 py-1 text-[10px] font-bold uppercase {{ $faq->is_active ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                            {{ $faq->is_active ? 'Active' : 'Hidden' }}
                        </button>
                    </form>
                    <a href="{{ route('admin.faqs.edit', $faq) }}" class="text-gold-primary hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" onsubmit="return confirm('Delete this FAQ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-400 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-10 text-center text-sm text-cream-light/65">
                No FAQs found for this tab.
            </div>
        @endforelse
    </div>
</x-layouts.admin>
