@php $b = $blog ?? null; @endphp

<div x-data="{
    title: @js(old('title', $b?->title ?? '')),
    slug: @js(old('slug', $b?->slug ?? '')),
    manualSlug: {{ $b ? 'true' : 'false' }},
    slugify(str) {
        return str.toLowerCase().trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    },
    onTitleInput() {
        if (!this.manualSlug) {
            this.slug = this.slugify(this.title);
        }
    }
}" class="space-y-5">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Blog Title *</label>
            <input type="text" name="title" x-model="title" @input="onTitleInput()" required class="input-luxury">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">URL Slug (Auto-generated, editable)</label>
            <input type="text" name="slug" x-model="slug" @input="manualSlug = true" {{ $b ? 'required' : '' }} placeholder="auto-generated-from-title" class="input-luxury">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Category *</label>
            <select name="category" required class="input-luxury">
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(old('category', $b?->category) === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Status *</label>
            <select name="status" required class="input-luxury">
                <option value="published" @selected(old('status', $b?->status ?? 'published') === 'published')>Published</option>
                <option value="draft" @selected(old('status', $b?->status) === 'draft')>Draft</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Author Name *</label>
            <input type="text" name="author_name" value="{{ old('author_name', $b?->author_name ?? auth()->user()->name) }}" required class="input-luxury">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Publish Date</label>
            <input type="date" name="published_at" value="{{ old('published_at', $b?->published_at?->format('Y-m-d') ?? now()->toDateString()) }}" class="input-luxury">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Upload Featured Image (16:9 recommended)</label>
            <input type="file" name="featured_image" accept="image/*" class="text-xs text-cream-light/80">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Or Featured Image URL</label>
            <input type="url" name="featured_image_url" value="{{ old('featured_image_url') }}" placeholder="https://..." class="input-luxury">
        </div>
    </div>

    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1">Short Excerpt *</label>
        <textarea name="excerpt" rows="2" required maxlength="600" placeholder="2-line summary shown on blog cards..." class="input-luxury">{{ old('excerpt', $b?->excerpt) }}</textarea>
    </div>

    <!-- Rich Text / WYSIWYG Content Editor (Quill v2 with clean fallback) -->
    <div>
        <label class="block text-xs font-semibold text-gold-primary mb-1.5">Full Article Content (Rich Text Editor) *</label>
        <div id="quill-wrapper" class="rounded-xl border border-gold-primary/20 bg-navy-dark/80 overflow-hidden">
            <div id="blog-editor" class="min-h-[260px] text-sm text-cream-light"></div>
        </div>
        <textarea id="blog-content-input" name="content" rows="10" class="input-luxury mt-2">{{ old('content', $b?->content) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2 border-t border-gold-primary/15">
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">SEO Meta Title</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $b?->meta_title) }}" class="input-luxury">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">SEO Meta Description</label>
            <input type="text" name="meta_description" value="{{ old('meta_description', $b?->meta_description) }}" class="input-luxury">
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<style>
    .ql-toolbar.ql-snow { border: none; border-bottom: 1px solid rgba(223, 190, 136, 0.2); background: #0B111E; }
    .ql-container.ql-snow { border: none; color: #F4EFEA; font-family: inherit; }
    .ql-snow .ql-stroke { stroke: #DFBE88; }
    .ql-snow .ql-fill { fill: #DFBE88; }
    .ql-snow .ql-picker { color: #DFBE88; }
    .ql-editor.ql-blank::before { color: rgba(244, 239, 234, 0.4); }
</style>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const textarea = document.getElementById('blog-content-input');
        const wrapper = document.getElementById('quill-wrapper');
        if (typeof Quill === 'undefined') {
            wrapper.style.display = 'none';
            textarea.required = true;
            return;
        }
        textarea.style.display = 'none';
        const quill = new Quill('#blog-editor', {
            theme: 'snow',
            placeholder: 'Write your casting article, audition tips, or industry insights...',
            modules: {
                toolbar: [
                    [{ header: [2, 3, false] }],
                    ['bold', 'italic', 'underline', 'blockquote'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link', 'clean']
                ]
            }
        });
        if (textarea.value) {
            quill.root.innerHTML = textarea.value;
        }
        const syncContent = () => {
            const html = quill.root.innerHTML;
            textarea.value = html === '<p><br></p>' ? '' : html;
        };
        quill.on('text-change', syncContent);
        textarea.closest('form')?.addEventListener('submit', syncContent);
    });
</script>
