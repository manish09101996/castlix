<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (City $city) {
            if (empty($city->slug)) {
                $city->slug = Str::slug($city->name);
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public static function defaultId(string $preferredSlug = 'pune'): ?int
    {
        return static::where('slug', $preferredSlug)->value('id')
            ?? static::active()->orderBy('name')->value('id');
    }

    public function talentProfiles(): HasMany
    {
        return $this->hasMany(TalentProfile::class);
    }

    public function castingCalls(): HasMany
    {
        return $this->hasMany(CastingCall::class);
    }
}
