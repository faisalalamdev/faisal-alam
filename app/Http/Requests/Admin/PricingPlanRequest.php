<?php

namespace App\Http\Requests\Admin;

use App\Models\PricingPlan;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PricingPlanRequest extends FormRequest
{
    /**
     * Only signed-in admins reach this request (auth:admin middleware).
     */
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    /**
     * Normalise the slug before validating.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('name'))),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category' => ['required', Rule::in(PricingPlan::CATEGORIES)],
            'type' => ['required', Rule::in(array_keys(PricingPlan::TYPES))],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('pricing_plans', 'slug')->ignore($this->route('plan'))],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'priceNote' => ['nullable', 'string', 'max:100'],
            'delivery' => ['nullable', 'string', 'max:60'],
            'support' => ['nullable', 'string', 'max:60'],
            'order' => ['required', 'integer', 'min:1', 'max:9999'],
            'featured' => ['boolean'],
            'visible' => ['boolean'],
            'features' => ['array', 'max:30'],
            'features.*' => ['nullable', 'string', 'max:255'],
            'deliverables' => ['array', 'max:30'],
            'deliverables.*' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Custom messages that match the admin panel wording.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.unique' => 'This slug is already used.',
            'price.integer' => 'Enter the price in whole taka (numbers only).',
            'order.min' => 'Enter an order number (1 or more).',
        ];
    }

    /**
     * Validated data mapped to database columns.
     *
     * @return array<string, mixed>
     */
    public function planData(): array
    {
        $data = $this->validated();
        $list = fn (array $items) => array_values(array_filter(array_map(fn ($item) => trim((string) $item), $items), 'strlen'));

        return [
            'category' => $data['category'],
            'type' => $data['type'],
            'name' => $data['name'],
            'slug' => $data['slug'],
            'tagline' => $data['tagline'] ?? null,
            'description' => $data['description'],
            'price' => (int) $data['price'],
            'price_note' => $data['priceNote'] ?? null,
            'delivery_time' => $data['delivery'] ?? null,
            'support_period' => $data['support'] ?? null,
            'sort_order' => (int) $data['order'],
            'is_featured' => (bool) ($data['featured'] ?? false),
            'visible' => (bool) ($data['visible'] ?? false),
            'features' => $list($data['features'] ?? []),
            'deliverables' => $list($data['deliverables'] ?? []),
        ];
    }
}
