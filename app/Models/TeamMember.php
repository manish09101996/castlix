<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'designation',
        'city',
        'bio',
        'photo',
        'linkedin_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getPhotoUrlAttribute(): string
    {
        if (! $this->photo) {
            return 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=700&q=80';
        }

        if (Str::startsWith($this->photo, ['http://', 'https://', '/'])) {
            return $this->photo;
        }

        if (Str::startsWith($this->photo, 'images/')) {
            return asset($this->photo);
        }

        return asset('storage/' . ltrim($this->photo, '/'));
    }
}
