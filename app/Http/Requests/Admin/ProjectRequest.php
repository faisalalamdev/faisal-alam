<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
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
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('title'))),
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
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('projects', 'slug')->ignore($this->route('project'))],
            'category' => ['required', 'string', 'max:100'],
            'industry' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'url' => ['required', 'url:http,https', 'max:500'],
            'summary' => ['required', 'string', 'max:220'],
            'description' => ['nullable', 'string', 'max:10000'],
            'featured' => ['boolean'],
            'visible' => ['boolean'],
            'image' => ['nullable', 'string'],
            'stack' => ['array', 'max:30'],
            'stack.*' => ['string', 'max:60'],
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
            'slug.unique' => 'This slug is already used.',
            'url.url' => 'Enter a valid URL starting with http:// or https://',
            'summary.max' => 'Keep the summary under 220 characters.',
        ];
    }

    /**
     * Validated data mapped to database columns.
     *
     * @return array<string, mixed>
     */
    public function projectData(): array
    {
        $data = $this->validated();

        return [
            'title' => $data['title'],
            'slug' => $data['slug'],
            'category' => $data['category'],
            'industry' => $data['industry'] ?? null,
            'role' => $data['role'] ?? null,
            'url' => $data['url'],
            'summary' => $data['summary'],
            'description' => ($data['description'] ?? null) ?: $data['summary'],
            'featured' => (bool) ($data['featured'] ?? false),
            'visible' => (bool) ($data['visible'] ?? true),
            'stack' => array_values(array_filter($data['stack'] ?? [], 'strlen')),
            'features' => array_values(array_filter($data['features'] ?? [], 'strlen')),
        ];
    }
}
