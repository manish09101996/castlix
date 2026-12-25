<?php

namespace App\Services;

use App\Models\Shortlist;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ShortlistService
{
    private ?string $memoKey = null;
    private ?array $memoIds = null;

    public function getShortlistedIds(): array
    {
        $key = Auth::check() ? 'u:' . Auth::id() : 's:' . session()->getId();

        if ($this->memoKey === $key && $this->memoIds !== null) {
            return $this->memoIds;
        }

        if (Auth::check()) {
            $ids = Shortlist::where('user_id', Auth::id())
                ->pluck('talent_profile_id')
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();
        } else {
            $sessionId = session()->getId();
            $ids = Shortlist::where('session_id', $sessionId)
                ->pluck('talent_profile_id')
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();
        }

        $this->memoKey = $key;
        $this->memoIds = $ids;

        return $ids;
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
        $this->memoIds = null;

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
        $this->memoIds = null;

        if (Auth::check()) {
            Shortlist::where('user_id', Auth::id())->delete();
        } else {
            Shortlist::where('session_id', session()->getId())->delete();
        }
    }

    public function migrateSessionToUser(string $previousSessionId, User $user): void
    {
        $this->memoIds = null;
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
