<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LaboratoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('facilities') && is_string($this->input('facilities'))) {
            $this->merge([
                'facilities' => array_values(array_filter(array_map(
                    'trim',
                    preg_split('/\r\n|\r|\n/', $this->input('facilities')) ?: [],
                ))),
            ]);
        }
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:191',
                Rule::unique('laboratories', 'slug')->ignore($this->route('record'), 'slug'),
            ],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('laboratories', 'code')->ignore($this->route('record'), 'slug'),
            ],
            'category' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'head' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
