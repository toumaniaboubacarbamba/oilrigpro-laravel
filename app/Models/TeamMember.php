<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TeamMember extends Model
{
    protected $fillable = ['name', 'slug', 'position', 'photo', 'email', 'phone', 'bio', 'shift', 'certification', 'location', 'social_links', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return ['social_links' => 'array', 'is_published' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saving(fn (TeamMember $member) => $member->slug = $member->slug ?: Str::slug($member->name));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo ? asset('storage/' . ltrim($this->photo, '/')) : asset('images/team-placeholder.webp');
    }
}
