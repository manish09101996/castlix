<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SuccessStoryRequest;
use App\Models\SuccessStory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SuccessStoryController extends Controller
{
    public function index(): View
    {
        $stories = SuccessStory::latest()->paginate(12);
        return view('admin.success-stories.index', compact('stories'));
    }

    public function create(): View
    {
        return view('admin.success-stories.create');
    }

    public function store(SuccessStoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $coverImage = $data['cover_image_url'] ?? null;
        if ($request->hasFile('cover_image')) {
            $coverImage = $request->file('cover_image')->store('success-stories', 'public');
        }

        SuccessStory::create([
            'title' => $data['title'],
            'slug' => SuccessStory::generateUniqueSlug($data['title']),
            'client_brand' => $data['client_brand'],
            'category' => $data['category'],
            'cover_image' => $coverImage,
            'description' => $data['description'],
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('admin.success-stories.index')->with('success', 'Success story added.');
    }

    public function edit(SuccessStory $successStory): View
    {
        return view('admin.success-stories.edit', compact('successStory'));
    }

    public function update(SuccessStoryRequest $request, SuccessStory $successStory): RedirectResponse
    {
        $data = $request->validated();

        $coverImage = $successStory->cover_image;
        if ($request->hasFile('cover_image')) {
            if ($coverImage && ! str_starts_with($coverImage, 'http')) {
                Storage::disk('public')->delete($coverImage);
            }
            $coverImage = $request->file('cover_image')->store('success-stories', 'public');
        } elseif (! empty($data['cover_image_url'])) {
            $coverImage = $data['cover_image_url'];
        }

        $successStory->update([
            'title' => $data['title'],
            'client_brand' => $data['client_brand'],
            'category' => $data['category'],
            'cover_image' => $coverImage,
            'description' => $data['description'],
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.success-stories.index')->with('success', 'Success story updated.');
    }

    public function togglePublish(SuccessStory $successStory): RedirectResponse
    {
        $successStory->update(['is_published' => ! $successStory->is_published]);
        return back()->with('success', 'Publish status updated.');
    }

    public function destroy(SuccessStory $successStory): RedirectResponse
    {
        if ($successStory->cover_image && ! str_starts_with($successStory->cover_image, 'http')) {
            Storage::disk('public')->delete($successStory->cover_image);
        }
        $successStory->delete();

        return redirect()->route('admin.success-stories.index')->with('success', 'Success story deleted.');
    }
}
