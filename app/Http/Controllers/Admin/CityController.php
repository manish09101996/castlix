<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CityController extends Controller
{
    public function index(): View
    {
        $cities = City::withCount('talentProfiles')->orderBy('name')->get();
        return view('admin.cities.index', compact('cities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:cities,name'],
        ]);

        City::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'is_active' => true,
        ]);

        return back()->with('success', 'City added.');
    }

    public function update(Request $request, City $city): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:cities,name,' . $city->id],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $city->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'City updated.');
    }

    public function destroy(City $city): RedirectResponse
    {
        if ($city->talentProfiles()->exists() || $city->castingCalls()->exists()) {
            return back()->with('error', 'Cannot delete city with linked talent profiles or casting calls.');
        }

        $city->delete();
        return back()->with('success', 'City deleted.');
    }
}
