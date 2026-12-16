<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgeGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgeGroupController extends Controller
{
    public function index(): View
    {
        $ageGroups = AgeGroup::orderBy('is_child_group')->orderBy('min_age')->get();
        return view('admin.age-groups.index', compact('ageGroups'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:40'],
            'min_age' => ['required', 'integer', 'min:0', 'max:99'],
            'max_age' => ['required', 'integer', 'gte:min_age', 'max:99'],
            'is_child_group' => ['nullable', 'boolean'],
        ]);

        AgeGroup::create([
            'label' => $validated['label'],
            'min_age' => $validated['min_age'],
            'max_age' => $validated['max_age'],
            'is_child_group' => $request->boolean('is_child_group'),
            'is_active' => true,
        ]);

        return back()->with('success', 'Age group added.');
    }

    public function update(Request $request, AgeGroup $ageGroup): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:40'],
            'min_age' => ['required', 'integer', 'min:0', 'max:99'],
            'max_age' => ['required', 'integer', 'gte:min_age', 'max:99'],
            'is_child_group' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $ageGroup->update([
            'label' => $validated['label'],
            'min_age' => $validated['min_age'],
            'max_age' => $validated['max_age'],
            'is_child_group' => $request->boolean('is_child_group'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Age group updated.');
    }

    public function destroy(AgeGroup $ageGroup): RedirectResponse
    {
        $ageGroup->delete();
        return back()->with('success', 'Age group deleted.');
    }
}
