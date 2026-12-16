<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Mail\EnquiryReceivedMail;
use App\Models\Enquiry;
use App\Models\Faq;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\SuccessStory;
use App\Models\TalentProfile;
use App\Models\TeamMember;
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
            ->take(4)
            ->get();

        if ($featuredTalents->count() < 4) {
            $featuredTalents = TalentProfile::with('city')
                ->published()
                ->latest()
                ->take(4)
                ->get();
        }

        $stories = SuccessStory::published()->latest()->take(4)->get();
        $settings = SiteSetting::allSettings();

        return view('pages.home', compact('featuredTalents', 'stories', 'settings'));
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

        return back()->with('success', 'Thank you! Your enquiry has been received by the CASTLIX casting desk.');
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
}
