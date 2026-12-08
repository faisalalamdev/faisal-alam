<?php

namespace App\Models;

use App\Services\Currency;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['category', 'type', 'name', 'slug', 'tagline', 'description', 'price', 'price_note', 'delivery_time', 'support_period', 'features', 'deliverables', 'is_featured', 'visible', 'sort_order'])]
class PricingPlan extends Model
{
    /**
     * Service categories, in display order.
     */
    public const CATEGORIES = ['Laravel', 'WordPress'];

    /**
     * Package types and their public labels.
     *
     * @var array<string, string>
     */
    public const TYPES = [
        'portfolio' => 'Portfolio',
        'ecommerce' => 'E-commerce',
    ];

    /**
     * Budget ranges offered on the contact form, in taka.
     *
     * @var list<array{0: int, 1: int|null}>
     */
    public const BUDGET_RANGES = [
        [0, 15000],
        [15000, 30000],
        [30000, 75000],
        [75000, 150000],
        [150000, null],
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'features' => 'array',
            'deliverables' => 'array',
            'is_featured' => 'boolean',
            'visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Plans shown on the website, in display order.
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('visible', true)->ordered();
    }

    /**
     * Display order.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * "৳28,000".
     */
    public function formattedPrice(): string
    {
        return Currency::format($this->price);
    }

    /**
     * "Portfolio" / "E-commerce".
     */
    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst((string) $this->type);
    }

    /**
     * The contact-form budget range this plan's price falls in.
     */
    public function budgetLabel(): string
    {
        foreach (self::BUDGET_RANGES as [$min, $max]) {
            if ($max === null || $this->price < $max) {
                return self::budgetRangeLabel($min, $max);
            }
        }

        return '';
    }

    /**
     * Every budget option shown on the contact form.
     *
     * @return list<string>
     */
    public static function budgetOptions(): array
    {
        return array_map(fn (array $range) => self::budgetRangeLabel(...$range), self::BUDGET_RANGES);
    }

    /**
     * "Under ৳15,000", "৳15,000 – ৳30,000" or "৳1,50,000+".
     */
    private static function budgetRangeLabel(int $min, ?int $max): string
    {
        return match (true) {
            $min === 0 => 'Under '.Currency::format($max),
            $max === null => Currency::format($min).'+',
            default => Currency::format($min).' – '.Currency::format($max),
        };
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
            'category' => $this->category,
            'type' => $this->type,
            'name' => $this->name,
            'slug' => $this->slug,
            'tagline' => $this->tagline,
            'description' => $this->description,
            'price' => $this->price,
            'priceLabel' => $this->formattedPrice(),
            'priceNote' => $this->price_note,
            'delivery' => $this->delivery_time,
            'support' => $this->support_period,
            'features' => $this->features ?? [],
            'deliverables' => $this->deliverables ?? [],
            'featured' => (bool) $this->is_featured,
            'visible' => (bool) $this->getAttribute('visible'),
            'order' => $this->sort_order,
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
