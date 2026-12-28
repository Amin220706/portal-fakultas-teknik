<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'type',
    'title',
    'slug',
    'subtitle',
    'body',
    'items',
    'photo',
    'is_active',
])]
class Page extends Model
{
    public const TYPE_LEADER = 'leader';

    public const TYPE_VISION_MISSION = 'vision_mission';

    /** @use HasFactory<PageFactory> */
    use HasFactory, HasMediaUrl;

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->photo);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'items' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @param  Builder<Page>  $query
     * @return Builder<Page>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
