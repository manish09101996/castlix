<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Database\Seeders\BlogSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureReady();

        $blogs = Blog::query()
            ->when($request->search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('author_name', 'like', "%{$search}%");
                });
            })
            ->when($request->category, fn ($q, $cat) => $q->where('category', $cat))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $categories = Blog::CATEGORIES;

        return view('admin.blogs.index', compact('blogs', 'categories'));
    }

    public function create(): View
    {
        $this->ensureReady();
        $categories = Blog::CATEGORIES;

        return view('admin.blogs.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureReady();

        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('blogs', 'slug')],
            'category' => ['required', 'string', 'max:80'],
            'featured_image' => ['nullable', 'image', 'max:5120'],
            'featured_image_url' => ['nullable', 'url', 'max:500'],
            'excerpt' => ['required', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:120'],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $featuredImage = $data['featured_image_url'] ?? null;
        if ($request->hasFile('featured_image')) {
            $featuredImage = $request->file('featured_image')->store('blogs', 'public');
        }

        $slug = ! empty($data['slug'])
            ? Str::slug($data['slug'])
            : Blog::generateUniqueSlug($data['title']);

        if (Blog::where('slug', $slug)->exists()) {
            $slug = Blog::generateUniqueSlug($slug);
        }

        Blog::create([
            'title' => $data['title'],
            'slug' => $slug,
            'category' => $data['category'],
            'featured_image' => $featuredImage,
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'author_name' => $data['author_name'],
            'published_at' => $data['published_at'] ?? now()->toDateString(),
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post created successfully.');
    }

    public function edit(Blog $blog): View
    {
        $categories = Blog::CATEGORIES;
        return view('admin.blogs.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:220', Rule::unique('blogs', 'slug')->ignore($blog->id)],
            'category' => ['required', 'string', 'max:80'],
            'featured_image' => ['nullable', 'image', 'max:5120'],
            'featured_image_url' => ['nullable', 'url', 'max:500'],
            'excerpt' => ['required', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:120'],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $featuredImage = $blog->featured_image;
        if ($request->boolean('clear_featured_image')) {
            $this->deleteLocalImage($featuredImage);
            $featuredImage = null;
        }

        if ($request->hasFile('featured_image')) {
            $this->deleteLocalImage($featuredImage);
            $featuredImage = $request->file('featured_image')->store('blogs', 'public');
        } elseif (! empty($data['featured_image_url'])) {
            $this->deleteLocalImage($featuredImage);
            $featuredImage = $data['featured_image_url'];
        }

        $blog->update([
            'title' => $data['title'],
            'slug' => Str::slug($data['slug']) ?: Blog::generateUniqueSlug($data['title'], $blog->id),
            'category' => $data['category'],
            'featured_image' => $featuredImage,
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'author_name' => $data['author_name'],
            'published_at' => $data['published_at'] ?? $blog->published_at,
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post updated successfully.');
    }

    public function toggleStatus(Blog $blog): RedirectResponse
    {
        $blog->update([
            'status' => $blog->status === 'published' ? 'draft' : 'published',
        ]);

        return back()->with('success', 'Blog post status updated.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $this->deleteLocalImage($blog->featured_image);
        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post deleted.');
    }

    private function ensureReady(): void
    {
        if (! Schema::hasTable('blogs')) {
            Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_01_01_000014_create_blogs_table.php',
                '--force' => true,
            ]);

            if (Blog::count() === 0) {
                (new BlogSeeder())->run();
            }
        }
    }

    private function deleteLocalImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http') && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
