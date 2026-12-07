<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'category', 'industry', 'role', 'url', 'image', 'summary', 'description', 'features', 'stack', 'featured', 'visible', 'sort_order'])]
class Project extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'features' => 'array',
            'stack' => 'array',
            'featured' => 'boolean',
            'visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Use the slug in public URLs.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Only projects shown on the public website.
     */
    public function scopeVisible($query)
    {
        return $query->where('visible', true);
    }

    /**
     * Whether the project is shown on the public website. (Read through getAttribute: Eloquent
     * models already have a protected $visible property used for serialization.)
     */
    public function isVisible(): bool
    {
        return (bool) ($this->getAttribute('visible') ?? true);
    }

    /**
     * Newest first, with an optional manual order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('created_at')->orderByDesc('id');
    }

    /**
     * Two-letter monogram for the preview placeholder, e.g. "Euro Link" → "EL", "NebStock" → "NE".
     */
    public function initials(): string
    {
        $words = preg_split('/\s+/', trim((string) preg_replace('/[^\pL\pN ]+/u', ' ', (string) $this->title))) ?: [];
        $words = array_values(array_filter($words, fn ($word) => $word !== ''));

        if ($words === []) {
            return '•';
        }

        $first = mb_substr($words[0], 0, 1);
        $second = count($words) > 1 ? mb_substr(end($words), 0, 1) : mb_substr($words[0], 1, 1);

        return mb_strtoupper($first.$second);
    }

    /**
     * The live site host without scheme, e.g. "example.com".
     */
    public function host(): string
    {
        return preg_replace('#^https?://#', '', rtrim((string) $this->url, '/'));
    }

    /**
     * Shape used by the admin panel scripts.
     *
     * @return array<string, mixed>
     */
    public function toAdminArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category,
            'industry' => $this->industry,
            'role' => $this->role,
            'url' => $this->url,
            'image' => $this->image,
            'summary' => $this->summary,
            'description' => $this->description,
            'features' => $this->features ?? [],
            'stack' => $this->stack ?? [],
            'featured' => $this->featured,
            'visible' => $this->isVisible(),
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
