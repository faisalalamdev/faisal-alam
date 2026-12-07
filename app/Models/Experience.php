<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['type', 'title', 'org', 'start_label', 'end_label', 'points', 'sort_order'])]
class Experience extends Model
{
    public const TYPES = ['Job', 'Education', 'Training'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'points' => 'array',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Display order: manual order first, then newest entries.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    /**
     * "Start – End" label, e.g. "Oct 2024 – Present".
     */
    public function period(): string
    {
        return collect([$this->start_label, $this->end_label])->filter()->implode(' – ');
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
            'type' => $this->type,
            'title' => $this->title,
            'org' => $this->org,
            'start' => $this->start_label,
            'end' => $this->end_label,
            'points' => $this->points ?? [],
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
