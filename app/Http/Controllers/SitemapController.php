<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\CastingCall;
use App\Models\TalentProfile;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $xml = Cache::remember('castlix_sitemap_xml', 1800, function () {
            $staticUrls = [
                ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
                ['loc' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['loc' => route('casting-directors'), 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['loc' => route('our-team'), 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['loc' => route('success-stories'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('faqs'), 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['loc' => route('contact'), 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['loc' => route('privacy-policy'), 'priority' => '0.4', 'changefreq' => 'yearly'],
                ['loc' => route('terms'), 'priority' => '0.4', 'changefreq' => 'yearly'],
                ['loc' => route('services.modelling-portfolio'), 'priority' => '0.9', 'changefreq' => 'weekly'],
                ['loc' => route('services.casting-brands'), 'priority' => '0.9', 'changefreq' => 'weekly'],
                ['loc' => route('services.child-artists'), 'priority' => '0.9', 'changefreq' => 'weekly'],
                ['loc' => route('services.actors-models'), 'priority' => '0.9', 'changefreq' => 'weekly'],
                ['loc' => route('talent.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
                ['loc' => route('talent.male-actors'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('talent.female-actors'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('talent.models'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('talent.male-models'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('talent.female-models'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('talent.child-artists'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('casting-calls.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
                ['loc' => route('blog.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ];

            $talents = TalentProfile::published()->select(['slug', 'updated_at'])->get();
            $blogs = Blog::published()->select(['slug', 'updated_at'])->get();
            $castingCalls = CastingCall::open()->select(['slug', 'updated_at'])->get();

            return view('sitemap.xml', compact('staticUrls', 'talents', 'blogs', 'castingCalls'))->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
