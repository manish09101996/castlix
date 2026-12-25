<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Casting Tips',
        'Audition Guide',
        'Industry News',
        'Behind the Scenes',
    ];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'featured_image',
        'excerpt',
        'content',
        'author_name',
        'published_at',
        'meta_title',
        'meta_description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Blog $blog) {
            if (empty($blog->slug)) {
                $blog->slug = static::generateUniqueSlug($blog->title);
            }
            if (empty($blog->published_at)) {
                $blog->published_at = now()->toDateString();
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'blog-post';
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

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search) {
                $term = '%' . trim($search) . '%';
                $q->where(function (Builder $sub) use ($term) {
                    $sub->where('title', 'like', $term)
                        ->orWhere('excerpt', 'like', $term)
                        ->orWhere('content', 'like', $term)
                        ->orWhere('author_name', 'like', $term);
                });
            })
            ->when($filters['category'] ?? null, fn (Builder $q, string $category) => $q->where('category', $category));
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        if (! $this->featured_image) {
            return 'https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1200&q=80';
        }

        if (Str::startsWith($this->featured_image, ['http://', 'https://', '/'])) {
            return $this->featured_image;
        }

        if (Str::startsWith($this->featured_image, 'images/')) {
            return asset($this->featured_image);
        }

        return asset('storage/' . ltrim($this->featured_image, '/'));
    }

    public function getReadTimeTextAttribute(): string
    {
        $words = str_word_count(strip_tags((string) $this->content));
        $minutes = max(1, (int) ceil($words / 200));

        return $minutes . ' min read';
    }
}
