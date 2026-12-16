<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function index(): View
    {
        $members = TeamMember::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.team.index', compact('members'));
    }

    public function create(): View
    {
        return view('admin.team.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'designation' => ['required', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'photo_url' => ['nullable', 'url', 'max:500'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $photo = $data['photo_url'] ?? null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('team', 'public');
        }

        TeamMember::create([
            'name' => $data['name'],
            'designation' => $data['designation'],
            'city' => $data['city'] ?? null,
            'bio' => $data['bio'] ?? null,
            'photo' => $photo,
            'linkedin_url' => $data['linkedin_url'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.team.index')->with('success', 'Team member added.');
    }

    public function edit(TeamMember $team): View
    {
        return view('admin.team.edit', ['member' => $team]);
    }

    public function update(Request $request, TeamMember $team): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'designation' => ['required', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'photo_url' => ['nullable', 'url', 'max:500'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $photo = $team->photo;
        if ($request->hasFile('photo')) {
            if ($photo && ! str_starts_with($photo, 'http') && ! str_starts_with($photo, 'images/')) {
                Storage::disk('public')->delete($photo);
            }
            $photo = $request->file('photo')->store('team', 'public');
        } elseif (! empty($data['photo_url'])) {
            $photo = $data['photo_url'];
        }

        $team->update([
            'name' => $data['name'],
            'designation' => $data['designation'],
            'city' => $data['city'] ?? null,
            'bio' => $data['bio'] ?? null,
            'photo' => $photo,
            'linkedin_url' => $data['linkedin_url'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.team.index')->with('success', 'Team member updated.');
    }

    public function toggleActive(TeamMember $team): RedirectResponse
    {
        $team->update(['is_active' => ! $team->is_active]);
        return back()->with('success', 'Team member visibility updated.');
    }

    public function destroy(TeamMember $team): RedirectResponse
    {
        if ($team->photo && ! str_starts_with($team->photo, 'http') && ! str_starts_with($team->photo, 'images/')) {
            Storage::disk('public')->delete($team->photo);
        }
        $team->delete();

        return redirect()->route('admin.team.index')->with('success', 'Team member deleted.');
    }
}
