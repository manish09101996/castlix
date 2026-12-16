<x-layouts.admin heading="Success Stories">
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.success-stories.create') }}" class="btn-gold !text-xs">+ Add Success Story</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($stories as $story)
            <div class="rounded-2xl border border-gold-primary/20 bg-navy-card overflow-hidden flex flex-col">
                <div class="relative">
                    <img src="{{ $story->cover_image_url }}" alt="{{ $story->title }}" class="h-44 w-full object-cover">
                    <form method="POST" action="{{ route('admin.success-stories.toggle-publish', $story) }}" class="absolute top-3 right-3">
                        @csrf @method('PATCH')
                        <button type="submit" class="rounded-full px-3 py-1 text-[10px] font-bold uppercase {{ $story->is_published ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-navy-dark' }}">
                            {{ $story->is_published ? 'Published' : 'Draft' }}
                        </button>
                    </form>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] uppercase tracking-widest text-gold-primary">{{ $story->category }} &bull; {{ $story->client_brand }}</p>
                        <h3 class="mt-1 font-serif text-xl text-cream-light">{{ $story->title }}</h3>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gold-primary/15 flex justify-between text-xs">
                        <a href="{{ route('admin.success-stories.edit', $story) }}" class="text-gold-primary hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.success-stories.destroy', $story) }}" onsubmit="return confirm('Delete this success story?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $stories->links() }}</div>
</x-layouts.admin>
