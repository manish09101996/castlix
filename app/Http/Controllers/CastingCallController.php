<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuditionApplicationRequest;
use App\Mail\AuditionApplicationReceivedMail;
use App\Models\AuditionApplication;
use App\Models\CastingCall;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class CastingCallController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category', 'city_id']);

        $castingCalls = CastingCall::with('city')
            ->open()
            ->filter($filters)
            ->orderBy('audition_deadline')
            ->paginate(9)
            ->withQueryString();

        $cities = City::active()->orderBy('name')->get();
        $categories = CastingCall::CATEGORIES;

        return view('casting-calls.index', compact('castingCalls', 'cities', 'categories', 'filters'));
    }

    public function show(string $slug): View
    {
        $castingCall = CastingCall::with('city')->where('slug', $slug)->firstOrFail();

        return view('casting-calls.show', compact('castingCall'));
    }

    public function apply(StoreAuditionApplicationRequest $request, string $slug): RedirectResponse
    {
        $castingCall = CastingCall::where('slug', $slug)->firstOrFail();

        if ($castingCall->status !== 'open') {
            return back()->with('error', 'This casting call is currently closed.');
        }

        $data = $request->validated();

        $application = AuditionApplication::create([
            'casting_call_id' => $castingCall->id,
            'user_id' => $request->user()?->id,
            'applicant_name' => $data['applicant_name'],
            'age' => $data['age'],
            'city' => $data['city'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'portfolio_link' => $data['portfolio_link'] ?? null,
            'audition_video_url' => $data['audition_video_url'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        try {
            Mail::to(config('mail.admin_email'))->send(new AuditionApplicationReceivedMail($application));
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', 'Your audition application has been submitted successfully. Our casting team will review it shortly.');
    }
}
