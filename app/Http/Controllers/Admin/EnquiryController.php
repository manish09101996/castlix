<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\TalentProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $enquiries = Enquiry::with('user')
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->type, fn ($q, $type) => $q->where('enquiry_type', $type))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Batch-load all referenced shortlisted talents to prevent N+1 queries
        $allTalentIds = $enquiries->getCollection()
            ->pluck('talent_profile_ids')
            ->flatten()
            ->filter()
            ->unique()
            ->values();

        $talentsById = $allTalentIds->isNotEmpty()
            ? TalentProfile::with('city')->whereIn('id', $allTalentIds)->get()->keyBy('id')
            : collect();

        $enquiries->getCollection()->each(function (Enquiry $enquiry) use ($talentsById) {
            $ids = $enquiry->talent_profile_ids ?? [];
            $resolved = collect($ids)->map(fn ($id) => $talentsById->get($id))->filter()->values();
            $enquiry->setRelation('resolvedShortlistedTalents', $resolved);
        });

        return view('admin.enquiries.index', compact('enquiries'));
    }

    public function updateStatus(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,closed'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $enquiry->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $enquiry->admin_notes,
        ]);

        return back()->with('success', 'Enquiry updated.');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();
        return back()->with('success', 'Enquiry deleted.');
    }
}
