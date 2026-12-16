<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::orderBy('id')->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow_text' => ['nullable', 'string', 'max:150'],
            'page_title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:2000'],
            'hero_image' => ['nullable', 'image', 'max:5120'],
            'hero_image_url' => ['nullable', 'url', 'max:500'],
            'section_1_title' => ['nullable', 'string', 'max:255'],
            'section_1_body' => ['nullable', 'string'],
            'section_1_image' => ['nullable', 'image', 'max:5120'],
            'section_1_image_url' => ['nullable', 'url', 'max:500'],
            'section_2_title' => ['nullable', 'string', 'max:255'],
            'section_2_body' => ['nullable', 'string'],
            'extra_blocks' => ['nullable', 'array'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ]);

        $heroImage = $page->hero_image;
        if ($request->hasFile('hero_image')) {
            $this->deleteLocalImage($heroImage);
            $heroImage = $request->file('hero_image')->store('pages', 'public');
        } elseif (! empty($data['hero_image_url'])) {
            $heroImage = $data['hero_image_url'];
        }

        $section1Image = $page->section_1_image;
        if ($request->hasFile('section_1_image')) {
            $this->deleteLocalImage($section1Image);
            $section1Image = $request->file('section_1_image')->store('pages', 'public');
        } elseif (! empty($data['section_1_image_url'])) {
            $section1Image = $data['section_1_image_url'];
        }

        $extraBlocks = $page->extra_blocks ?? [];
        if (! empty($data['extra_blocks'])) {
            $extraBlocks = array_merge($extraBlocks, $data['extra_blocks']);
        }

        $page->update([
            'eyebrow_text' => $data['eyebrow_text'] ?? null,
            'page_title' => $data['page_title'],
            'subtitle' => $data['subtitle'] ?? null,
            'hero_image' => $heroImage,
            'section_1_title' => $data['section_1_title'] ?? null,
            'section_1_body' => $data['section_1_body'] ?? null,
            'section_1_image' => $section1Image,
            'section_2_title' => $data['section_2_title'] ?? null,
            'section_2_body' => $data['section_2_body'] ?? null,
            'extra_blocks' => $extraBlocks,
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('admin.pages.index')->with('success', "Page '{$page->page_title}' updated successfully.");
    }

    protected function deleteLocalImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http') && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
