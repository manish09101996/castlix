<?php

namespace App\Services;

use App\Models\Shortlist;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ShortlistService
{
    public function getShortlistedIds(): array
    {
        if (Auth::check()) {
            return Shortlist::where('user_id', Auth::id())
                ->pluck('talent_profile_id')
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();
        }

        $sessionId = session()->getId();

        return Shortlist::where('session_id', $sessionId)
            ->pluck('talent_profile_id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    public function getShortlistedProfiles(): Collection
    {
        $query = Shortlist::with(['talentProfile.city', 'talentProfile.galleries'])
            ->whereHas('talentProfile', fn ($q) => $q->published());

        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', session()->getId());
        }

        return $query->latest()->get()->pluck('talentProfile')->filter();
    }

    public function toggle(int $talentProfileId): bool
    {
        if (Auth::check()) {
            $existing = Shortlist::where('user_id', Auth::id())
                ->where('talent_profile_id', $talentProfileId)
                ->first();

            if ($existing) {
                $existing->delete();
                return false;
            }

            Shortlist::create([
                'user_id' => Auth::id(),
                'talent_profile_id' => $talentProfileId,
            ]);

            return true;
        }

        $sessionId = session()->getId();
        $existing = Shortlist::where('session_id', $sessionId)
            ->where('talent_profile_id', $talentProfileId)
            ->first();

        if ($existing) {
            $existing->delete();
            return false;
        }

        Shortlist::create([
            'session_id' => $sessionId,
            'talent_profile_id' => $talentProfileId,
        ]);

        return true;
    }

    public function clearCurrent(): void
    {
        if (Auth::check()) {
            Shortlist::where('user_id', Auth::id())->delete();
        } else {
            Shortlist::where('session_id', session()->getId())->delete();
        }
    }

    public function migrateSessionToUser(string $previousSessionId, User $user): void
    {
        $sessionShortlists = Shortlist::where('session_id', $previousSessionId)->get();

        foreach ($sessionShortlists as $item) {
            Shortlist::firstOrCreate([
                'user_id' => $user->id,
                'talent_profile_id' => $item->talent_profile_id,
            ]);
            $item->delete();
        }
    }
}
