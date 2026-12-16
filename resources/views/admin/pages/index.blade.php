<x-layouts.admin heading="Pages CMS">
    <p class="text-sm text-cream-light/70 mb-6">Edit headings, content, images, and SEO metadata for static frontend pages.</p>

    <div class="overflow-x-auto rounded-2xl border border-gold-primary/20 bg-navy-card">
        <table class="min-w-full divide-y divide-gold-primary/15 text-sm">
            <thead class="bg-navy-dark/70 text-left text-xs uppercase tracking-wider text-gold-primary">
                <tr>
                    <th class="px-5 py-3.5">Page Title</th>
                    <th class="px-5 py-3.5">URL Slug</th>
                    <th class="px-5 py-3.5">Last Updated</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gold-primary/10">
                @foreach($pages as $page)
                    <tr class="hover:bg-navy-dark/40">
                        <td class="px-5 py-4">
                            <p class="font-semibold text-cream-light">{{ $page->page_title }}</p>
                            <p class="text-xs text-cream-light/55">{{ $page->eyebrow_text }}</p>
                        </td>
                        <td class="px-5 py-4 text-xs text-gold-primary">/{{ $page->slug }}</td>
                        <td class="px-5 py-4 text-xs text-cream-light/65">{{ $page->updated_at->format('d M Y, h:i A') }}</td>
                        <td class="px-5 py-4 text-right space-x-3 text-xs">
                            <a href="{{ url('/' . $page->slug) }}" target="_blank" class="text-cream-light/70 hover:text-gold-primary">View</a>
                            <a href="{{ route('admin.pages.edit', $page) }}" class="btn-gold !px-4 !py-1.5 !text-xs">Edit Page</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.admin>
