<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $fillable = ['title', 'slug', 'short_description', 'description', 'image', 'icon', 'features', 'faqs', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return ['features' => 'array', 'faqs' => 'array', 'is_published' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saving(fn (Service $service) => $service->slug = $service->slug ?: Str::slug($service->title));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('images/service-1.webp');
        }

        if (str_starts_with($this->image, '/') || str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        return asset('storage/' . ltrim($this->image, '/'));
    }
}
