<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateTalentProfileRequest;
use App\Models\City;
use App\Models\TalentGallery;
use App\Models\TalentProfile;
use App\Services\ShortlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, ShortlistService $shortlistService): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isTalent()) {
            $profile = $user->talentProfile()->with(['city', 'galleries'])->first();
            $cities = City::active()->orderBy('name')->get();
            $applications = $user->auditionApplications()
                ->with('castingCall.city')
                ->latest()
                ->get();

            return view('dashboard.talent', compact('user', 'profile', 'cities', 'applications'));
        }

        $shortlistedTalents = $shortlistService->getShortlistedProfiles();
        $enquiries = $user->enquiries()->latest()->get();

        return view('dashboard.director', compact('user', 'shortlistedTalents', 'enquiries'));
    }

    public function updateTalentProfile(UpdateTalentProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $profile = $user->talentProfile ?? new TalentProfile(['user_id' => $user->id, 'is_published' => false]);

        $coverPhoto = $profile->cover_photo;
        if ($request->hasFile('cover_photo')) {
            if ($coverPhoto && ! str_starts_with($coverPhoto, 'http')) {
                Storage::disk('public')->delete($coverPhoto);
            }
            $coverPhoto = $request->file('cover_photo')->store('talents/covers', 'public');
        }

        $profile->fill([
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
        ]);

        if (! $profile->exists) {
            $profile->slug = TalentProfile::generateUniqueSlug($data['full_name']);
        }
        $profile->save();

        if ($request->hasFile('gallery_photos')) {
            $maxOrder = (int) $profile->galleries()->max('sort_order');
            foreach ($request->file('gallery_photos') as $file) {
                $path = $file->store('talents/gallery', 'public');
                $profile->galleries()->create([
                    'image_path' => $path,
                    'sort_order' => ++$maxOrder,
                ]);
            }
        }

        return back()->with('success', 'Your talent portfolio has been updated.');
    }

    public function deleteGalleryPhoto(Request $request, TalentGallery $gallery): RedirectResponse
    {
        $profile = $request->user()->talentProfile;
        if (! $profile || $gallery->talent_profile_id !== $profile->id) {
            abort(403);
        }

        if (! str_starts_with($gallery->image_path, 'http')) {
            Storage::disk('public')->delete($gallery->image_path);
        }
        $gallery->delete();

        return back()->with('success', 'Gallery photo removed.');
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'current_password' => ['nullable', 'required_with:password', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (! empty($validated['password'])) {
            if (! Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
            }
            $user->password = $validated['password'];
        }

        $user->name = $validated['name'];
        $user->phone = $validated['phone'];
        if ($user->isCastingDirector()) {
            $user->company_name = $validated['company_name'] ?? $user->company_name;
        }
        $user->save();

        return back()->with('success', 'Account settings updated.');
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
