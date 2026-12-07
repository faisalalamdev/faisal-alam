<?php

namespace App\Http\Requests\Admin;

use App\Models\Experience;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExperienceRequest extends FormRequest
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
            'type' => ['required', Rule::in(Experience::TYPES)],
            'title' => ['required', 'string', 'max:255'],
            'org' => ['required', 'string', 'max:255'],
            'start' => ['nullable', 'string', 'max:50'],
            'end' => ['nullable', 'string', 'max:50'],
            'points' => ['array', 'max:30'],
            'points.*' => ['string', 'max:500'],
        ];
    }

    /**
     * Custom attribute names that match the admin panel wording.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['org' => 'organisation'];
    }

    /**
     * Validated data mapped to database columns.
     *
     * @return array<string, mixed>
     */
    public function experienceData(): array
    {
        $data = $this->validated();

        return [
            'type' => $data['type'],
            'title' => $data['title'],
            'org' => $data['org'],
            'start_label' => $data['start'] ?? null,
            'end_label' => $data['end'] ?? null,
            'points' => array_values(array_filter($data['points'] ?? [], 'strlen')),
        ];
    }
}
