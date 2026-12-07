<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'icon', 'description', 'features', 'sort_order', 'visible'])]
class Service extends Model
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
            'visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Services shown on the website, in display order.
     */
    public function scopeVisible($query)
    {
        return $query->where('visible', true)->orderBy('sort_order')->orderBy('id');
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
            'icon' => $this->icon,
            'description' => $this->description,
            'features' => $this->features ?? [],
            'order' => $this->sort_order,
            'visible' => (bool) $this->getAttribute('visible'),
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
