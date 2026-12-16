<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditionApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'casting_call_id',
        'user_id',
        'applicant_name',
        'age',
        'city',
        'phone',
        'email',
        'portfolio_link',
        'audition_video_url',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'age' => 'integer',
        ];
    }

    public function castingCall(): BelongsTo
    {
        return $this->belongsTo(CastingCall::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
