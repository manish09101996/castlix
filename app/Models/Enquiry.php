<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'enquiry_type',
        'talent_profile_ids',
        'message',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'talent_profile_ids' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getShortlistedTalentsAttribute()
    {
        if ($this->relationLoaded('resolvedShortlistedTalents')) {
            return $this->getRelation('resolvedShortlistedTalents');
        }

        $ids = $this->talent_profile_ids ?? [];
        if (empty($ids)) {
            return collect();
        }

        return TalentProfile::with('city')->whereIn('id', $ids)->get();
    }
}
