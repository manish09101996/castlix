<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditionApplication;
use App\Models\CastingCall;
use App\Models\Enquiry;
use App\Models\TalentProfile;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_talent' => TalentProfile::count(),
            'published_talent' => TalentProfile::where('is_published', true)->count(),
            'draft_talent' => TalentProfile::where('is_published', false)->count(),
            'open_casting_calls' => CastingCall::where('status', 'open')->count(),
            'new_enquiries' => Enquiry::where('status', 'new')->count(),
            'total_users' => User::count(),
            'total_applications' => AuditionApplication::count(),
        ];

        $recentEnquiries = Enquiry::latest()->take(5)->get();
        $recentApplications = AuditionApplication::with('castingCall')->latest()->take(5)->get();
        $recentTalents = TalentProfile::with('city')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentEnquiries', 'recentApplications', 'recentTalents'));
    }
}
