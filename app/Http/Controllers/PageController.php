<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Mail\EnquiryReceivedMail;
use App\Models\Blog;
use App\Models\Client;
use App\Models\Enquiry;
use App\Models\Faq;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\SuccessStory;
use App\Models\TalentProfile;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $featuredTalents = TalentProfile::with('city')
            ->published()
            ->featured()
            ->latest()
            ->take(5)
            ->get();

        if ($featuredTalents->count() < 5) {
            $additionalTalents = TalentProfile::with('city')
                ->published()
                ->whereNotIn('id', $featuredTalents->pluck('id'))
                ->latest()
                ->take(5 - $featuredTalents->count())
                ->get();

            $featuredTalents = $featuredTalents->concat($additionalTalents);
        }

        $stories = SuccessStory::published()->latest()->take(4)->get();
        $settings = SiteSetting::allSettings();

        $testimonials = collect();
        $hasTestimonialsInDb = false;
        try {
            $testimonials = Testimonial::active()->get();
            $hasTestimonialsInDb = $testimonials->isNotEmpty() || Testimonial::exists();
        } catch (\Throwable) {
            $testimonials = collect();
        }

        $clients = collect();
        $hasClientsInDb = false;
        try {
            $clients = Client::active()->get();
            $hasClientsInDb = $clients->isNotEmpty() || Client::exists();
        } catch (\Throwable) {
            $clients = collect();
        }

        $latestBlogs = collect();
        try {
            $latestBlogs = Blog::published()->take(3)->get();
        } catch (\Throwable) {
            $latestBlogs = collect();
        }

        return view('pages.home', compact('featuredTalents', 'stories', 'settings', 'testimonials', 'hasTestimonialsInDb', 'clients', 'hasClientsInDb', 'latestBlogs'));
    }

    public function about(): View
    {
        $page = Page::findBySlug('about');
        return view('pages.about', compact('page'));
    }

    public function castingDirectors(): View
    {
        $talentCount = TalentProfile::published()->count();
        $page = Page::findBySlug('casting-directors');
        return view('pages.casting-directors', compact('talentCount', 'page'));
    }

    public function service(string $slug): View
    {
        $defaults = $this->defaultServiceContent($slug);
        $page = Page::findBySlug($slug);

        return view('pages.service', [
            'page' => $page,
            'slug' => $slug,
            'defaults' => $defaults,
        ]);
    }

    public function ourTeam(): View
    {
        $members = TeamMember::active()->get();
        return view('pages.our-team', compact('members'));
    }

    public function successStories(): View
    {
        $stories = SuccessStory::published()->latest()->paginate(9);
        return view('pages.success-stories', compact('stories'));
    }

    public function faqs(): View
    {
        $groupedFaqs = Faq::active()->get()->groupBy('category');
        return view('pages.faqs', compact('groupedFaqs'));
    }

    public function contact(): View
    {
        $settings = SiteSetting::allSettings();
        return view('pages.contact', compact('settings'));
    }

    public function storeContact(StoreEnquiryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $talentIds = null;
        if (! empty($data['talent_profile_id'])) {
            $talentIds = [(int) $data['talent_profile_id']];
        }

        $enquiry = Enquiry::create([
            'user_id' => $request->user()?->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'enquiry_type' => $data['enquiry_type'],
            'talent_profile_ids' => $talentIds,
            'message' => $data['message'],
            'status' => 'new',
        ]);

        try {
            $adminEmail = SiteSetting::getValue('contact_email') ?: config('mail.admin_email');
            Mail::to($adminEmail)->send(new EnquiryReceivedMail($enquiry));
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', 'Thank you! Your enquiry has been received by the CASTLIX Pune casting desk.');
    }

    public function privacyPolicy(): View
    {
        $page = Page::findBySlug('privacy-policy');
        return view('pages.privacy-policy', compact('page'));
    }

    public function terms(): View
    {
        $page = Page::findBySlug('terms-and-conditions');
        return view('pages.terms', compact('page'));
    }

    protected function defaultServiceContent(string $slug): array
    {
        return match ($slug) {
            'modelling-portfolio-shoots-pune' => [
                'eyebrow' => 'Portfolio Packages • Pimple Saudagar, Pune',
                'title' => 'Modelling Portfolio Shoots in Pune',
                'subtitle' => 'Studio-lit editorial portraits, clean digitals, and lookbooks crafted at our Pimple Saudagar studio to launch your modelling & acting career.',
                'section_1_title' => 'Why Casting Directors Look at Portfolio Quality First',
                'section_1_body' => "A great portfolio gives directors and fashion brands immediate clarity on your range—from natural daylight digitals to high-fashion studio frames.\n\nAt CASTLIX Pune, our creative directors, stylists, and portrait photographers guide every pose, expression, and wardrobe change so fresh faces and experienced models leave with agency-ready comp cards.",
                'section_2_title' => 'What Every Pune Portfolio Package Includes',
                'section_2_body' => "Studio & natural-light looks, guided posing direction, professional retouching, digital comp card layout, and priority onboarding to the CASTLIX talent directory.",
                'cta_text' => 'Book Your Portfolio Shoot',
                'cta_route' => route('contact'),
                'highlights' => ['3 to 5 Curated Studio Looks', 'Natural-Light Digitals & Comp Card', 'Guided Posing & Styling Direction', 'Priority CASTLIX Directory Listing'],
                'meta_title' => 'Modelling Portfolio Shoots in Pune | CASTLIX Studio Pimple Saudagar',
                'meta_description' => 'Book professional modelling portfolio shoots and portfolio packages in Pimple Saudagar, Pune. Agency-ready digitals, comp cards, and studio lookbooks by CASTLIX.',
            ],
            'casting-for-brands-pune' => [
                'eyebrow' => 'Brand Partnerships • Pune & Maharashtra',
                'title' => 'Casting for Brands in Pune',
                'subtitle' => 'End-to-end commercial casting, brand partnership talent, and self-tape look tests for ad films, e-commerce campaigns, and digital launches.',
                'section_1_title' => 'Fast, Curated Commercial Casting from Pune',
                'section_1_body' => "Whether you are shooting a television commercial, lifestyle brand film, jewellery campaign, or e-commerce catalog, CASTLIX delivers pre-vetted artist shortlists aligned with your brief, age group, and budget.\n\nCoordinate directly with our Pimple Saudagar casting desk for custom self-tapes, availability checks, studio look tests, and usage agreements.",
                'section_2_title' => 'Built for Ad Agencies, D2C Brands & Production Houses',
                'section_2_body' => "Filter candidates across Pune, Mumbai, Bangalore, and pan-India hubs, shortlist your favourites online, and receive curated audition decks within 24 hours.",
                'cta_text' => 'Start a Brand Casting Brief',
                'cta_route' => route('contact'),
                'highlights' => ['24-Hour Curated Talent Decks', 'Commercial Models & Screen Actors', 'Custom Self-Tapes & Look Tests', 'Complete Shoot & Contract Support'],
                'meta_title' => 'Casting for Brands in Pune | Commercial & Brand Partnerships — CASTLIX',
                'meta_description' => 'Hire commercial models, actors, and influencers for ad films and brand partnerships in Pune. Curated casting decks and audition coordination by CASTLIX.',
            ],
            'child-artists-pune' => [
                'eyebrow' => 'Safe & Supervised • Pimple Saudagar, Pune',
                'title' => 'Child Artists Casting in Pune',
                'subtitle' => 'Expressive, camera-friendly child performers (ages 0–17) with parent-supervised workshops and auditions in Pune.',
                'section_1_title' => 'Nurturing Young Performers Safely',
                'section_1_body' => "Child talent casting requires patience, warmth, and strict guardian supervision. At CASTLIX Pune, every audition and studio session is designed to keep children relaxed, confident, and joyful on camera.\n\nFrom FMCG television commercials and festive campaigns to family web series and feature films, we match brands with expressive young faces across 0–5, 6–12, and 13–17 age brackets.",
                'section_2_title' => 'For Parents & Guardians in Pune',
                'section_2_body' => "Parents can register their child's draft profile online, update recent photos, and receive verified casting call alerts for shoots in Pune and nearby production hubs.",
                'cta_text' => 'Explore Child Artists',
                'cta_route' => route('talent.child-artists'),
                'highlights' => ['Ages 0–5, 6–12 & 13–17 Brackets', '100% Parent-Supervised Auditions', 'Camera Confidence Workshops', 'Verified Commercial & Film Briefs'],
                'meta_title' => 'Child Artists Casting in Pune | Kid Models & Actors — CASTLIX',
                'meta_description' => 'Discover verified child artists and kid models in Pune for TVCs, festive campaigns, and films. Safe, parent-supervised casting at CASTLIX Pimple Saudagar.',
            ],
            default => [
                'eyebrow' => 'Talent Representation • Pune',
                'title' => 'Actors and Models in Pune',
                'subtitle' => 'Discover verified male & female actors, editorial fashion models, and fresh screen faces based in Pune for films, OTT series, and brand shoots.',
                'section_1_title' => 'Pune’s Curated Roster of Screen & Runway Talent',
                'section_1_body' => "Pune is home to exceptional theatre performers, bilingual Marathi-Hindi-English actors, and commercial fashion models.\n\nBrowse CASTLIX's curated directory by age bracket, city, and category—review showreels, measurements, and multi-photo portfolios, and shortlist your cast in one click.",
                'section_2_title' => 'Join CASTLIX Pune as an Actor or Model',
                'section_2_body' => "Create your artist account online with Pune pre-selected as your home hub, upload your portfolio photos and showreel, and apply directly to open casting calls.",
                'cta_text' => 'Browse Pune Talent',
                'cta_route' => route('talent.index', ['cities' => [\App\Models\City::defaultId('pune')]]),
                'highlights' => ['Male & Female Screen Actors', 'Editorial & Commercial Models', 'Bilingual Marathi, Hindi & English Talent', 'Instant Digital Shortlisting'],
                'meta_title' => 'Actors and Models in Pune | Hire Verified Talent — CASTLIX',
                'meta_description' => 'Explore verified actors and fashion models in Pune for feature films, OTT web series, print shoots, and commercials on CASTLIX.',
            ],
        };
    }
}
