<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category']);

        $blogs = Blog::published()
            ->filter($filters)
            ->paginate(9)
            ->withQueryString();

        $categories = Blog::CATEGORIES;

        return view('blog.index', compact('blogs', 'categories', 'filters'));
    }

    public function show(string $slug): View
    {
        $blog = Blog::published()->where('slug', $slug)->firstOrFail();

        $relatedBlogs = Blog::published()
            ->where('id', '!=', $blog->id)
            ->where('category', $blog->category)
            ->take(3)
            ->get();

        if ($relatedBlogs->count() < 3) {
            $more = Blog::published()
                ->where('id', '!=', $blog->id)
                ->whereNotIn('id', $relatedBlogs->pluck('id'))
                ->take(3 - $relatedBlogs->count())
                ->get();

            $relatedBlogs = $relatedBlogs->concat($more);
        }

        return view('blog.show', compact('blog', 'relatedBlogs'));
    }
}
