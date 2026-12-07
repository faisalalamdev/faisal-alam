<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'kind', 'date_label', 'read_time', 'image', 'excerpt', 'body', 'status', 'published_at'])]
class Post extends Model
{
    public const STATUS_PUBLISHED = 'published';

    public const STATUS_DRAFT = 'draft';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'body' => 'array',
            'published_at' => 'datetime',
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
     * Only posts visible to the public.
     */
    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * Newest first.
     */
    public function scopeLatestFirst($query)
    {
        return $query->orderByDesc('published_at')->orderByDesc('created_at')->orderByDesc('id');
    }

    /**
     * Plain-text version of the body, used for word counts and meta data.
     */
    public function plainText(): string
    {
        return collect($this->body ?? [])
            ->map(fn ($block) => is_array($block['c'] ?? null) ? implode(' ', $block['c']) : (string) ($block['c'] ?? ''))
            ->implode(' ');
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
            'kind' => $this->kind,
            'date' => $this->date_label,
            'read' => $this->read_time,
            'image' => $this->image,
            'excerpt' => $this->excerpt,
            'body' => $this->body ?? [],
            'status' => $this->status,
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
