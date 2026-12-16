<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'eyebrow_text',
        'page_title',
        'subtitle',
        'hero_image',
        'section_1_title',
        'section_1_body',
        'section_1_image',
        'section_2_title',
        'section_2_body',
        'extra_blocks',
        'meta_title',
        'meta_description',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'extra_blocks' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public static function findBySlug(string $slug): ?self
    {
        return static::where('slug', $slug)->first();
    }

    public function getHeroImageUrlAttribute(): ?string
    {
        return $this->resolveImage($this->hero_image);
    }

    public function getSection1ImageUrlAttribute(): ?string
    {
        return $this->resolveImage($this->section_1_image);
    }

    protected function resolveImage(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/' . ltrim($path, '/'));
    }
}
