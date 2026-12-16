<x-layouts.admin :heading="'Edit Story: ' . $successStory->title">
    <form method="POST" action="{{ route('admin.success-stories.update', $successStory) }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5 max-w-3xl">
        @csrf @method('PUT')
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Title *</label>
            <input type="text" name="title" value="{{ old('title', $successStory->title) }}" required class="input-luxury">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Client Brand *</label>
                <input type="text" name="client_brand" value="{{ old('client_brand', $successStory->client_brand) }}" required class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Category *</label>
                <input type="text" name="category" value="{{ old('category', $successStory->category) }}" required class="input-luxury">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Replace Cover Image</label>
                <input type="file" name="cover_image" accept="image/*" class="text-xs text-cream-light/80">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Or Cover Image URL</label>
                <input type="url" name="cover_image_url" value="{{ old('cover_image_url') }}" class="input-luxury">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Description *</label>
            <textarea name="description" rows="4" required class="input-luxury">{{ old('description', $successStory->description) }}</textarea>
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-cream-light">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $successStory->is_published)) class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
            <span>Published</span>
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-gold">Update Story</button>
            <a href="{{ route('admin.success-stories.index') }}" class="btn-outline-gold">Cancel</a>
        </div>
    </form>
</x-layouts.admin>
