<x-layouts.admin heading="Blogs & Insights Manager">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title or author..." class="input-luxury !w-56">
            <select name="category" class="input-luxury !w-44">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            <select name="status" class="input-luxury !w-36">
                <option value="">All Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
            <button type="submit" class="btn-outline-gold !text-xs">Filter</button>
        </form>
        <a href="{{ route('admin.blogs.create') }}" class="btn-gold !text-xs">+ Add Blog Post</a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-gold-primary/20 bg-navy-card">
        <table class="min-w-full divide-y divide-gold-primary/15 text-sm">
            <thead class="bg-navy-dark/70 text-left text-xs uppercase tracking-wider text-gold-primary">
                <tr>
                    <th class="px-5 py-3.5">Article</th>
                    <th class="px-5 py-3.5">Category</th>
                    <th class="px-5 py-3.5">Author / Date</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gold-primary/10">
                @forelse($blogs as $blog)
                    <tr class="hover:bg-navy-dark/40">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $blog->featured_image_url }}" alt="{{ $blog->title }}" class="h-12 w-20 rounded-lg object-cover shrink-0">
                                <div class="min-w-0">
                                    <p class="font-semibold text-cream-light truncate max-w-xs">{{ $blog->title }}</p>
                                    <p class="text-xs text-cream-light/50 truncate max-w-xs">/blog/{{ $blog->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-gold-primary font-medium">{{ $blog->category }}</td>
                        <td class="px-5 py-3.5 text-xs text-cream-light/75">
                            {{ $blog->author_name }}<br>
                            <span class="text-cream-light/50">{{ $blog->published_at?->format('d M Y') ?? 'Unscheduled' }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('admin.blogs.toggle-status', $blog) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="rounded-full px-3 py-1 text-[10px] font-bold uppercase {{ $blog->status === 'published' ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-navy-dark' }}">
                                    {{ ucfirst($blog->status) }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-3 text-xs whitespace-nowrap">
                            @if($blog->status === 'published')
                                <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="text-cream-light/70 hover:text-gold-primary">View</a>
                            @endif
                            <a href="{{ route('admin.blogs.edit', $blog) }}" class="text-gold-primary hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" class="inline" onsubmit="return confirm('Delete this blog post?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-sm text-cream-light/65">
                            No blog posts found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $blogs->links() }}</div>
</x-layouts.admin>
