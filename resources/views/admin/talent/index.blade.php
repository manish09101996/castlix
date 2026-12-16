<x-layouts.admin heading="Talent Profiles">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search talent name..." class="input-luxury !w-56">
            <select name="category" class="input-luxury !w-44">
                <option value="">All Categories</option>
                @foreach(\App\Models\TalentProfile::CATEGORIES as $val => $label)
                    <option value="{{ $val }}" @selected(request('category') === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="status" class="input-luxury !w-36">
                <option value="">All Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
            <button type="submit" class="btn-outline-gold !text-xs">Filter</button>
        </form>
        <a href="{{ route('admin.talent.create') }}" class="btn-gold !text-xs">+ Add Talent Profile</a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-gold-primary/20 bg-navy-card">
        <table class="min-w-full divide-y divide-gold-primary/15 text-sm">
            <thead class="bg-navy-dark/70 text-left text-xs uppercase tracking-wider text-gold-primary">
                <tr>
                    <th class="px-5 py-3.5">Artist</th>
                    <th class="px-5 py-3.5">Category</th>
                    <th class="px-5 py-3.5">Age / City</th>
                    <th class="px-5 py-3.5">Published</th>
                    <th class="px-5 py-3.5">Featured</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gold-primary/10">
                @foreach($talents as $talent)
                    <tr class="hover:bg-navy-dark/40">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $talent->cover_photo_url }}" alt="{{ $talent->full_name }}" class="h-10 w-10 rounded-lg object-cover object-top">
                                <div>
                                    <p class="font-semibold text-cream-light">{{ $talent->full_name }}</p>
                                    <p class="text-xs text-cream-light/50">{{ $talent->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-cream-light/85">{{ $talent->category_label }}</td>
                        <td class="px-5 py-3.5 text-xs text-cream-light/75">{{ $talent->age }} yrs &bull; {{ $talent->city?->name }}</td>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('admin.talent.toggle-publish', $talent) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="rounded-full px-3 py-1 text-[11px] font-semibold {{ $talent->is_published ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                                    {{ $talent->is_published ? 'Published' : 'Draft' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('admin.talent.toggle-featured', $talent) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="rounded-full px-3 py-1 text-[11px] font-semibold {{ $talent->is_featured ? 'bg-gold-primary text-navy-dark' : 'bg-navy-dark text-cream-light/60' }}">
                                    {{ $talent->is_featured ? 'Featured' : 'Standard' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-3 text-xs">
                            <a href="{{ route('admin.talent.edit', $talent) }}" class="text-gold-primary hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.talent.destroy', $talent) }}" class="inline" onsubmit="return confirm('Delete this talent profile?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $talents->links() }}</div>
</x-layouts.admin>
