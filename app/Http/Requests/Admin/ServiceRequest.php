<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    /**
     * Only signed-in admins reach this request (auth:admin middleware).
     */
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:4'],
            'order' => ['required', 'integer', 'min:1', 'max:9999'],
            'description' => ['required', 'string', 'max:2000'],
            'visible' => ['boolean'],
            'features' => ['array', 'max:30'],
            'features.*' => ['string', 'max:255'],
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
            'order.min' => 'Enter an order number (1 or more).',
            'icon.max' => 'Use 1–4 characters for the icon.',
        ];
    }

    /**
     * Validated data mapped to database columns.
     *
     * @return array<string, mixed>
     */
    public function serviceData(): array
    {
        $data = $this->validated();

        return [
            'title' => $data['title'],
            'icon' => $data['icon'],
            'sort_order' => (int) $data['order'],
            'description' => $data['description'],
            'visible' => (bool) ($data['visible'] ?? false),
            'features' => array_values(array_filter($data['features'] ?? [], 'strlen')),
        ];
    }
}
