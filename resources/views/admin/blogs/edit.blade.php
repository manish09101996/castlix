<x-layouts.admin :heading="'Edit Blog Post: ' . $blog->title">
    <form method="POST" action="{{ route('admin.blogs.update', $blog) }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-6 max-w-5xl">
        @csrf
        @method('PUT')

        @if($blog->featured_image)
            <div class="flex flex-wrap items-center gap-5 pb-4 border-b border-gold-primary/15">
                <img src="{{ $blog->featured_image_url }}" alt="{{ $blog->title }}"
                     class="h-24 w-44 rounded-xl object-cover border border-gold-primary/30">
                <div class="space-y-2">
                    <p class="text-xs uppercase tracking-widest text-gold-primary font-semibold">Current Featured Image</p>
                    <label class="inline-flex items-center gap-2 text-xs text-red-300 cursor-pointer">
                        <input type="checkbox" name="clear_featured_image" value="1" class="rounded bg-navy-dark border-red-400/40">
                        <span>Remove custom image (revert to default)</span>
                    </label>
                </div>
            </div>
        @endif

        @include('admin.blogs._form', ['blog' => $blog])

        <div class="flex gap-3 pt-4">
            <button type="submit" class="btn-gold">Update Blog Post</button>
            <a href="{{ route('admin.blogs.index') }}" class="btn-outline-gold">Back</a>
        </div>
    </form>
</x-layouts.admin>
