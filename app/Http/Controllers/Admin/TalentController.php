<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTalentProfileRequest;
use App\Http\Requests\Admin\UpdateTalentProfileRequest;
use App\Models\City;
use App\Models\TalentGallery;
use App\Models\TalentProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TalentController extends Controller
{
    public function index(Request $request): View
    {
        $talents = TalentProfile::with('city')
            ->when($request->search, fn ($q, $s) => $q->where('full_name', 'like', "%{$s}%"))
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->when($request->status === 'published', fn ($q) => $q->where('is_published', true))
            ->when($request->status === 'draft', fn ($q) => $q->where('is_published', false))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.talent.index', compact('talents'));
    }

    public function create(): View
    {
        $cities = City::orderBy('name')->get();
        $talentUsers = User::where('role', User::ROLE_TALENT)->orderBy('name')->get();

        return view('admin.talent.create', compact('cities', 'talentUsers'));
    }

    public function store(StoreTalentProfileRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $coverPhoto = $data['cover_photo_url'] ?? null;
        if ($request->hasFile('cover_photo')) {
            $coverPhoto = $request->file('cover_photo')->store('talents/covers', 'public');
        }

        $talent = TalentProfile::create([
            'user_id' => $data['user_id'] ?? null,
            'full_name' => $data['full_name'],
            'slug' => TalentProfile::generateUniqueSlug($data['full_name']),
            'gender' => $data['gender'],
            'category' => $data['category'],
            'age' => $data['age'],
            'city_id' => $data['city_id'],
            'height' => $data['height'] ?? null,
            'languages' => $this->splitCsv($data['languages'] ?? ''),
            'skills' => $this->splitCsv($data['skills'] ?? ''),
            'bio' => $data['bio'] ?? null,
            'showreel_url' => $data['showreel_url'] ?? null,
            'cover_photo' => $coverPhoto,
            'is_published' => $request->boolean('is_published'),
            'is_featured' => $request->boolean('is_featured'),
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
        ]);

        if ($request->hasFile('gallery_photos')) {
            foreach ($request->file('gallery_photos') as $idx => $file) {
                $path = $file->store('talents/gallery', 'public');
                $talent->galleries()->create([
                    'image_path' => $path,
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        return redirect()->route('admin.talent.index')->with('success', 'Talent profile created successfully.');
    }

    public function edit(TalentProfile $talent): View
    {
        $talent->load('galleries');
        $cities = City::orderBy('name')->get();
        $talentUsers = User::where('role', User::ROLE_TALENT)->orderBy('name')->get();

        return view('admin.talent.edit', compact('talent', 'cities', 'talentUsers'));
    }

    public function update(UpdateTalentProfileRequest $request, TalentProfile $talent): RedirectResponse
    {
        $data = $request->validated();

        $coverPhoto = $talent->cover_photo;
        if ($request->hasFile('cover_photo')) {
            if ($coverPhoto && ! str_starts_with($coverPhoto, 'http')) {
                Storage::disk('public')->delete($coverPhoto);
            }
            $coverPhoto = $request->file('cover_photo')->store('talents/covers', 'public');
        } elseif (! empty($data['cover_photo_url'])) {
            $coverPhoto = $data['cover_photo_url'];
        }

        $talent->update([
            'user_id' => $data['user_id'] ?? null,
            'full_name' => $data['full_name'],
            'gender' => $data['gender'],
            'category' => $data['category'],
            'age' => $data['age'],
            'city_id' => $data['city_id'],
            'height' => $data['height'] ?? null,
            'languages' => $this->splitCsv($data['languages'] ?? ''),
            'skills' => $this->splitCsv($data['skills'] ?? ''),
            'bio' => $data['bio'] ?? null,
            'showreel_url' => $data['showreel_url'] ?? null,
            'cover_photo' => $coverPhoto,
            'is_published' => $request->boolean('is_published'),
            'is_featured' => $request->boolean('is_featured'),
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
        ]);

        if ($request->hasFile('gallery_photos')) {
            $maxOrder = (int) $talent->galleries()->max('sort_order');
            foreach ($request->file('gallery_photos') as $file) {
                $path = $file->store('talents/gallery', 'public');
                $talent->galleries()->create([
                    'image_path' => $path,
                    'sort_order' => ++$maxOrder,
                ]);
            }
        }

        return redirect()->route('admin.talent.index')->with('success', 'Talent profile updated successfully.');
    }

    public function destroy(TalentProfile $talent): RedirectResponse
    {
        if ($talent->cover_photo && ! str_starts_with($talent->cover_photo, 'http')) {
            Storage::disk('public')->delete($talent->cover_photo);
        }

        foreach ($talent->galleries as $photo) {
            if (! str_starts_with($photo->image_path, 'http')) {
                Storage::disk('public')->delete($photo->image_path);
            }
        }

        $talent->delete();

        return redirect()->route('admin.talent.index')->with('success', 'Talent profile deleted.');
    }

    public function togglePublish(TalentProfile $talent): RedirectResponse
    {
        $talent->update(['is_published' => ! $talent->is_published]);
        return back()->with('success', 'Publish status updated.');
    }

    public function toggleFeatured(TalentProfile $talent): RedirectResponse
    {
        $talent->update(['is_featured' => ! $talent->is_featured]);
        return back()->with('success', 'Featured status updated.');
    }

    public function destroyGallery(TalentGallery $gallery): RedirectResponse
    {
        if (! str_starts_with($gallery->image_path, 'http')) {
            Storage::disk('public')->delete($gallery->image_path);
        }
        $gallery->delete();

        return back()->with('success', 'Gallery image deleted.');
    }

    public function updateGalleryOrder(Request $request, TalentGallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $gallery->update(['sort_order' => $validated['sort_order']]);

        return back()->with('success', 'Gallery sort order updated.');
    }

    protected function splitCsv(?string $input): array
    {
        return collect(explode(',', (string) $input))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}
