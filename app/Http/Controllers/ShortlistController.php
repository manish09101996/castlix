<?php

namespace App\Http\Controllers;

use App\Mail\EnquiryReceivedMail;
use App\Models\Enquiry;
use App\Models\TalentProfile;
use App\Services\ShortlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ShortlistController extends Controller
{
    public function toggle(TalentProfile $talentProfile, ShortlistService $shortlistService): JsonResponse
    {
        $shortlisted = $shortlistService->toggle($talentProfile->id);
        $ids = $shortlistService->getShortlistedIds();

        return response()->json([
            'shortlisted' => $shortlisted,
            'count' => count($ids),
            'ids' => $ids,
        ]);
    }

    public function index(ShortlistService $shortlistService): View
    {
        $shortlistedTalents = $shortlistService->getShortlistedProfiles();

        return view('shortlist.index', compact('shortlistedTalents'));
    }

    public function submitBooking(Request $request, ShortlistService $shortlistService): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ]);

        $ids = $shortlistService->getShortlistedIds();
        if (empty($ids)) {
            return back()->with('error', 'Your shortlist is currently empty. Please add at least one talent profile first.');
        }

        $enquiry = Enquiry::create([
            'user_id' => $request->user()?->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'enquiry_type' => 'shortlist_booking',
            'talent_profile_ids' => $ids,
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        try {
            Mail::to(config('mail.admin_email'))->send(new EnquiryReceivedMail($enquiry));
        } catch (\Throwable $e) {
            report($e);
        }

        $shortlistService->clearCurrent();

        return redirect()->route('shortlist.index')
            ->with('success', 'Your shortlist booking / audition request has been sent to our casting directors!');
    }
}
