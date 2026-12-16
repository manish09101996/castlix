<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TalentProfile extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'male_actor' => 'Male Actor',
        'female_actor' => 'Female Actor',
        'male_model' => 'Male Model',
        'female_model' => 'Female Model',
        'child_artist' => 'Child Artist',
    ];

    protected $fillable = [
        'user_id',
        'full_name',
        'slug',
        'gender',
        'category',
        'age',
        'city_id',
        'height',
        'languages',
        'skills',
        'bio',
        'showreel_url',
        'cover_photo',
        'is_published',
        'is_featured',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'languages' => 'array',
            'skills' => 'array',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TalentProfile $profile) {
            if (empty($profile->slug)) {
                $profile->slug = static::generateUniqueSlug($profile->full_name);
            }
        });
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'talent';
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(TalentGallery::class)->orderBy('sort_order');
    }

    public function shortlists(): HasMany
    {
        return $this->hasMany(Shortlist::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search) {
                $term = '%' . trim($search) . '%';
                $q->where(function (Builder $sub) use ($term) {
                    $sub->where('full_name', 'like', $term)
                        ->orWhere('bio', 'like', $term);
                });
            })
            ->when($filters['category'] ?? null, function (Builder $q, $category) {
                if ($category === 'models') {
                    $q->whereIn('category', ['male_model', 'female_model']);
                } elseif (is_array($category)) {
                    $q->whereIn('category', $category);
                } else {
                    $q->where('category', $category);
                }
            })
            ->when($filters['gender'] ?? null, fn (Builder $q, string $gender) => $q->where('gender', $gender))
            ->when(! empty($filters['age_group']), function (Builder $q) use ($filters) {
                $group = AgeGroup::where('label', $filters['age_group'])->first();
                if ($group) {
                    $q->whereBetween('age', [$group->min_age, $group->max_age]);
                }
            })
            ->when(isset($filters['min_age']) && $filters['min_age'] !== '' && $filters['min_age'] !== null, function (Builder $q) use ($filters) {
                $q->where('age', '>=', (int) $filters['min_age']);
            })
            ->when(isset($filters['max_age']) && $filters['max_age'] !== '' && $filters['max_age'] !== null, function (Builder $q) use ($filters) {
                $q->where('age', '<=', (int) $filters['max_age']);
            })
            ->when(! empty($filters['cities']), function (Builder $q) use ($filters) {
                $cities = array_filter((array) $filters['cities']);
                if (! empty($cities)) {
                    $q->whereHas('city', function (Builder $cityQuery) use ($cities) {
                        $cityQuery->whereIn('id', $cities)
                            ->orWhereIn('slug', $cities)
                            ->orWhereIn('name', $cities);
                    });
                }
            });
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? Str::headline($this->category);
    }

    public function getCoverPhotoUrlAttribute(): string
    {
        if (! $this->cover_photo) {
            return 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=80';
        }

        if (Str::startsWith($this->cover_photo, ['http://', 'https://', '/'])) {
            return $this->cover_photo;
        }

        return asset('storage/' . ltrim($this->cover_photo, '/'));
    }

    public function getEmbedShowreelUrlAttribute(): ?string
    {
        if (! $this->showreel_url) {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([A-Za-z0-9_-]{6,})/', $this->showreel_url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        if (preg_match('/vimeo\.com\/(\d+)/', $this->showreel_url, $matches)) {
            return 'https://player.vimeo.com/video/' . $matches[1];
        }

        return $this->showreel_url;
    }
}
