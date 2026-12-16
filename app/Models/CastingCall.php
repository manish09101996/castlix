<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CastingCall extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Film',
        'Web Series',
        'TVC/Ad',
        'Print Shoot',
        'Music Video',
    ];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'city_id',
        'age_range',
        'gender_requirement',
        'description',
        'requirements',
        'audition_deadline',
        'status',
        'banner_image',
    ];

    protected function casts(): array
    {
        return [
            'audition_deadline' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (CastingCall $call) {
            if (empty($call->slug)) {
                $call->slug = static::generateUniqueSlug($call->title);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'casting-call';
        $slug = $base;
        $counter = 1;

        while (static::query()
            ->when($ignoreId, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(AuditionApplication::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'open');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search) {
                $term = '%' . trim($search) . '%';
                $q->where(function (Builder $sub) use ($term) {
                    $sub->where('title', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->when($filters['category'] ?? null, fn (Builder $q, string $cat) => $q->where('category', $cat))
            ->when($filters['city_id'] ?? null, fn (Builder $q, $cityId) => $q->where('city_id', $cityId))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status));
    }

    public function getBannerImageUrlAttribute(): string
    {
        if (! $this->banner_image) {
            return 'https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1200&q=80';
        }

        if (Str::startsWith($this->banner_image, ['http://', 'https://', '/'])) {
            return $this->banner_image;
        }

        return asset('storage/' . ltrim($this->banner_image, '/'));
    }
}
