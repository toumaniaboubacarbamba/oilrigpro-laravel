<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'image', 'project_date', 'client', 'location', 'service',
        'description', 'quote', 'quote_author', 'strengths', 'gallery', 'is_published', 'sort_order',
    ];

    protected static function booted(): void
    {
        // Slug laissé vide dans l'admin : on le fabrique à partir du titre (et on évite les doublons)
        static::saving(function (Project $project) {
            if (blank($project->slug)) {
                $base = Str::slug((string) $project->title) ?: 'projet';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $project->id ?? 0)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $project->slug = $slug;
            }
        });
    }

    protected function casts(): array
    {
        return [
            'project_date' => 'date',
            'strengths' => 'array',
            'gallery' => 'array',
            'is_published' => 'boolean',
        ];
    }

    /** L'adresse d'un projet utilise son slug : /portfolio/{slug} */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Projets visibles sur le site, dans l'ordre choisi dans l'admin */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }

    /** Transforme un chemin enregistré en adresse utilisable dans <img src> */
    public static function urlFor(?string $path): string
    {
        if (! $path) {
            return '';
        }
        if (str_starts_with($path, '/') || str_starts_with($path, 'http')) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    public function getImageUrlAttribute(): string
    {
        return self::urlFor($this->image);
    }

    /** @return array<int, string> */
    public function getGalleryUrlsAttribute(): array
    {
        return collect($this->gallery ?? [])->map(fn ($path) => self::urlFor($path))->all();
    }
}
