<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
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
            'slug' => ['required', 'string', 'max:255', Rule::unique('posts', 'slug')->ignore($this->route('post'))],
            'kind' => ['required', 'string', 'max:100'],
            'date' => ['nullable', 'string', 'max:50'],
            'read' => ['nullable', 'string', 'max:50'],
            'excerpt' => ['required', 'string', 'max:500'],
            'metaTitle' => ['nullable', 'string', 'max:255'],
            'metaDescription' => ['nullable', 'string', 'max:320'],
            'metaKeywords' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in([Post::STATUS_PUBLISHED, Post::STATUS_DRAFT])],
            'image' => ['nullable', 'string'],
            'body' => ['required', 'array', 'min:1', 'max:200'],
            'body.*.t' => ['required', Rule::in(['p', 'h', 'ul', 'code'])],
            'body.*.c' => ['required'],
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
            'body.required' => 'Add at least one content block.',
            'body.min' => 'Add at least one content block.',
        ];
    }

    /**
     * Validated data mapped to database columns.
     *
     * @return array<string, mixed>
     */
    public function postData(): array
    {
        $data = $this->validated();

        $body = collect($data['body'])->map(function (array $block) {
            $content = $block['t'] === 'ul'
                ? array_values(array_filter(array_map('trim', array_map('strval', (array) $block['c'])), 'strlen'))
                : trim((string) (is_array($block['c']) ? implode("\n", $block['c']) : $block['c']));

            return ['t' => $block['t'], 'c' => $content];
        })->filter(fn (array $block) => $block['c'] !== '' && $block['c'] !== [])->values()->all();

        return [
            'title' => $data['title'],
            'slug' => $data['slug'],
            'kind' => $data['kind'],
            'date_label' => $data['date'] ?? null,
            'read_time' => $data['read'] ?? null,
            'excerpt' => $data['excerpt'],
            'meta_title' => $data['metaTitle'] ?? null,
            'meta_description' => $data['metaDescription'] ?? null,
            'meta_keywords' => $data['metaKeywords'] ?? null,
            'status' => $data['status'],
            'body' => $body,
        ];
    }
}
