<x-layouts.admin :heading="'Edit Page: /' . $page->slug">
    <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-6 max-w-4xl">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Eyebrow Text</label>
                <input type="text" name="eyebrow_text" value="{{ old('eyebrow_text', $page->eyebrow_text) }}" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Page Title *</label>
                <input type="text" name="page_title" value="{{ old('page_title', $page->page_title) }}" required class="input-luxury">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Subtitle / Intro Paragraph</label>
            <textarea name="subtitle" rows="3" class="input-luxury">{{ old('subtitle', $page->subtitle) }}</textarea>
        </div>

        <div class="pt-4 border-t border-gold-primary/15 space-y-4">
            <h3 class="font-serif text-xl text-gold-primary">Section 1</h3>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Section 1 Title</label>
                <input type="text" name="section_1_title" value="{{ old('section_1_title', $page->section_1_title) }}" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Section 1 Body</label>
                <textarea name="section_1_body" rows="5" class="input-luxury">{{ old('section_1_body', $page->section_1_body) }}</textarea>
            </div>

            @if($page->section_1_image_url)
                <img src="{{ $page->section_1_image_url }}" alt="Section 1 Image" class="h-36 rounded-xl object-cover border border-gold-primary/25">
            @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gold-primary mb-1">Upload Section 1 Image</label>
                    <input type="file" name="section_1_image" accept="image/*" class="text-xs text-cream-light/80">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gold-primary mb-1">Or Section 1 Image URL</label>
                    <input type="url" name="section_1_image_url" value="{{ old('section_1_image_url') }}" class="input-luxury">
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-gold-primary/15 space-y-4">
            <h3 class="font-serif text-xl text-gold-primary">Section 2</h3>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Section 2 Title</label>
                <input type="text" name="section_2_title" value="{{ old('section_2_title', $page->section_2_title) }}" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Section 2 Body</label>
                <textarea name="section_2_body" rows="4" class="input-luxury">{{ old('section_2_body', $page->section_2_body) }}</textarea>
            </div>
        </div>

        @if($page->slug === 'about')
            @php $blocks = $page->extra_blocks ?? []; @endphp
            <div class="pt-4 border-t border-gold-primary/15 space-y-4">
                <h3 class="font-serif text-xl text-gold-primary">Highlight Counters</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">Stat 1 Value &amp; Label</label>
                        <input type="text" name="extra_blocks[stat_1_value]" value="{{ $blocks['stat_1_value'] ?? '500+' }}" class="input-luxury mb-2">
                        <input type="text" name="extra_blocks[stat_1_label]" value="{{ $blocks['stat_1_label'] ?? 'Curated Profiles' }}" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">Stat 2 Value &amp; Label</label>
                        <input type="text" name="extra_blocks[stat_2_value]" value="{{ $blocks['stat_2_value'] ?? '8' }}" class="input-luxury mb-2">
                        <input type="text" name="extra_blocks[stat_2_label]" value="{{ $blocks['stat_2_label'] ?? 'Metro Talent Hubs' }}" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">Stat 3 Value &amp; Label</label>
                        <input type="text" name="extra_blocks[stat_3_value]" value="{{ $blocks['stat_3_value'] ?? '120+' }}" class="input-luxury mb-2">
                        <input type="text" name="extra_blocks[stat_3_label]" value="{{ $blocks['stat_3_label'] ?? 'Campaigns Cast' }}" class="input-luxury">
                    </div>
                </div>
            </div>
        @endif

        <div class="pt-4 border-t border-gold-primary/15 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">SEO Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">SEO Meta Description</label>
                <input type="text" name="meta_description" value="{{ old('meta_description', $page->meta_description) }}" class="input-luxury">
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-gold">Save Page Changes</button>
            <a href="{{ route('admin.pages.index') }}" class="btn-outline-gold">Back</a>
        </div>
    </form>
</x-layouts.admin>
