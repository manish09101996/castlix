<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CastingCallRequest;
use App\Models\AuditionApplication;
use App\Models\CastingCall;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CastingCallController extends Controller
{
    public function index(): View
    {
        $castingCalls = CastingCall::with('city')
            ->withCount('applications')
            ->latest()
            ->paginate(12);

        return view('admin.casting-calls.index', compact('castingCalls'));
    }

    public function create(): View
    {
        $cities = City::orderBy('name')->get();
        $categories = CastingCall::CATEGORIES;
        return view('admin.casting-calls.create', compact('cities', 'categories'));
    }

    public function store(CastingCallRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $bannerImage = $data['banner_image_url'] ?? null;
        if ($request->hasFile('banner_image')) {
            $bannerImage = $request->file('banner_image')->store('casting-calls', 'public');
        }

        CastingCall::create([
            'title' => $data['title'],
            'slug' => CastingCall::generateUniqueSlug($data['title']),
            'category' => $data['category'],
            'city_id' => $data['city_id'],
            'age_range' => $data['age_range'],
            'gender_requirement' => $data['gender_requirement'],
            'description' => $data['description'],
            'requirements' => $data['requirements'],
            'audition_deadline' => $data['audition_deadline'],
            'status' => $data['status'],
            'banner_image' => $bannerImage,
        ]);

        return redirect()->route('admin.casting-calls.index')->with('success', 'Casting call created.');
    }

    public function show(CastingCall $castingCall): View
    {
        $castingCall->load(['city', 'applications' => fn ($q) => $q->latest()]);
        return view('admin.casting-calls.show', compact('castingCall'));
    }

    public function edit(CastingCall $castingCall): View
    {
        $cities = City::orderBy('name')->get();
        $categories = CastingCall::CATEGORIES;
        return view('admin.casting-calls.edit', compact('castingCall', 'cities', 'categories'));
    }

    public function update(CastingCallRequest $request, CastingCall $castingCall): RedirectResponse
    {
        $data = $request->validated();

        $bannerImage = $castingCall->banner_image;
        if ($request->hasFile('banner_image')) {
            if ($bannerImage && ! str_starts_with($bannerImage, 'http')) {
                Storage::disk('public')->delete($bannerImage);
            }
            $bannerImage = $request->file('banner_image')->store('casting-calls', 'public');
        } elseif (! empty($data['banner_image_url'])) {
            $bannerImage = $data['banner_image_url'];
        }

        $castingCall->update([
            'title' => $data['title'],
            'category' => $data['category'],
            'city_id' => $data['city_id'],
            'age_range' => $data['age_range'],
            'gender_requirement' => $data['gender_requirement'],
            'description' => $data['description'],
            'requirements' => $data['requirements'],
            'audition_deadline' => $data['audition_deadline'],
            'status' => $data['status'],
            'banner_image' => $bannerImage,
        ]);

        return redirect()->route('admin.casting-calls.index')->with('success', 'Casting call updated.');
    }

    public function destroy(CastingCall $castingCall): RedirectResponse
    {
        if ($castingCall->banner_image && ! str_starts_with($castingCall->banner_image, 'http')) {
            Storage::disk('public')->delete($castingCall->banner_image);
        }
        $castingCall->delete();

        return redirect()->route('admin.casting-calls.index')->with('success', 'Casting call deleted.');
    }

    public function updateApplicationStatus(Request $request, AuditionApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,shortlisted,rejected'],
        ]);

        $application->update(['status' => $validated['status']]);

        return back()->with('success', 'Applicant status updated.');
    }
}
