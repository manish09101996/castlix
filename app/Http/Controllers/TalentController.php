<?php

namespace App\Http\Controllers;

use App\Models\AgeGroup;
use App\Models\City;
use App\Models\TalentProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TalentController extends Controller
{
    public function index(Request $request): View
    {
        return $this->renderDirectory($request, [
            'title' => 'Explore Our Talent',
            'subtitle' => 'Discover curated actors, fashion models, and child artists across India.',
            'forcedCategory' => null,
            'isChildDirectory' => false,
        ]);
    }

    public function maleActors(Request $request): View
    {
        return $this->renderDirectory($request, [
            'title' => 'Male Actors',
            'subtitle' => 'Versatile screen performers for feature films, OTT series, and commercials.',
            'forcedCategory' => 'male_actor',
            'isChildDirectory' => false,
        ]);
    }

    public function femaleActors(Request $request): View
    {
        return $this->renderDirectory($request, [
            'title' => 'Female Actors',
            'subtitle' => 'Leading actresses and dynamic performers ready for national & global productions.',
            'forcedCategory' => 'female_actor',
            'isChildDirectory' => false,
        ]);
    }

    public function models(Request $request): View
    {
        return $this->renderDirectory($request, [
            'title' => 'Fashion & Commercial Models',
            'subtitle' => 'Editorial, runway, luxury campaign, and commercial faces represented by CASTLIX.',
            'forcedCategory' => 'models',
            'isChildDirectory' => false,
        ]);
    }

    public function maleModels(Request $request): View
    {
        return $this->renderDirectory($request, [
            'title' => 'Male Models',
            'subtitle' => 'Editorial, runway, and luxury lifestyle male models across major hubs.',
            'forcedCategory' => 'male_model',
            'isChildDirectory' => false,
        ]);
    }

    public function femaleModels(Request $request): View
    {
        return $this->renderDirectory($request, [
            'title' => 'Female Models',
            'subtitle' => 'High-fashion editorial, beauty, and commercial female models.',
            'forcedCategory' => 'female_model',
            'isChildDirectory' => false,
        ]);
    }

    public function childArtists(Request $request): View
    {
        return $this->renderDirectory($request, [
            'title' => 'Child Artists',
            'subtitle' => 'Expressive young performers trained for TVCs, films, and family campaigns.',
            'forcedCategory' => 'child_artist',
            'isChildDirectory' => true,
        ]);
    }

    public function show(string $slug): View
    {
        $talent = TalentProfile::with(['city', 'galleries'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedTalents = TalentProfile::with('city')
            ->published()
            ->where('id', '!=', $talent->id)
            ->where('category', $talent->category)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('talent.show', compact('talent', 'relatedTalents'));
    }

    protected function renderDirectory(Request $request, array $config): View
    {
        $filters = $request->only(['search', 'category', 'min_age', 'max_age', 'age_group', 'cities']);

        if (! empty($config['forcedCategory'])) {
            $filters['category'] = $config['forcedCategory'];
        }

        $talents = TalentProfile::with('city')
            ->published()
            ->filter($filters)
            ->latest('is_featured')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $cities = City::active()->orderBy('name')->get();
        $ageGroups = AgeGroup::active()
            ->when($config['isChildDirectory'], fn ($q) => $q->where('is_child_group', true), fn ($q) => $q->where('is_child_group', false))
            ->orderBy('min_age')
            ->get();

        $minAgeLimit = $config['isChildDirectory'] ? 1 : 18;
        $maxAgeLimit = $config['isChildDirectory'] ? 17 : 65;

        return view('talent.index', [
            'talents' => $talents,
            'cities' => $cities,
            'ageGroups' => $ageGroups,
            'filters' => $filters,
            'pageTitle' => $config['title'],
            'pageSubtitle' => $config['subtitle'],
            'forcedCategory' => $config['forcedCategory'],
            'isChildDirectory' => $config['isChildDirectory'],
            'minAgeLimit' => $minAgeLimit,
            'maxAgeLimit' => $maxAgeLimit,
        ]);
    }
}
