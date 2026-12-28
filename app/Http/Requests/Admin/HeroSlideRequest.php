<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class HeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'primary_label' => ['nullable', 'string', 'max:255', 'required_with:primary_url'],
            'primary_url' => ['nullable', 'string', 'max:2048', 'required_with:primary_label'],
            'secondary_label' => ['nullable', 'string', 'max:255', 'required_with:secondary_url'],
            'secondary_url' => ['nullable', 'string', 'max:2048', 'required_with:secondary_label'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
