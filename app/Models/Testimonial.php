<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_name',
        'role_company',
        'quote',
        'photo',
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
            return 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80';
        }

        if (Str::startsWith($this->photo, ['http://', 'https://', '/'])) {
            return $this->photo;
        }

        if (Str::startsWith($this->photo, 'images/')) {
            return asset($this->photo);
        }

        return asset('storage/' . ltrim($this->photo, '/'));
    }

    public function getAttributionAttribute(): string
    {
        if ($this->client_name && $this->role_company) {
            return "{$this->client_name}, {$this->role_company}";
        }

        return $this->client_name ?: ($this->role_company ?? '');
    }
}
