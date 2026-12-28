<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('items.missions')) {
            $missions = $this->input('items.missions');
            $this->merge([
                'items' => [
                    ...(array) $this->input('items', []),
                    'missions' => is_array($missions)
                        ? array_values(array_filter(array_map('trim', $missions)))
                        : array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $missions)))),
                ],
            ]);
        }

        if ($this->has('items.values')) {
            $values = $this->input('items.values');
            $rows = is_array($values)
                ? $values
                : preg_split('/\r\n|\r|\n/', (string) $values);

            $this->merge([
                'items' => [
                    ...(array) $this->input('items', []),
                    'values' => array_values(array_map(function ($row): array {
                        $parts = array_map('trim', explode('|', (string) $row, 3));

                        return [
                            'icon' => $parts[0] ?? 'verified',
                            'title' => $parts[1] ?? '',
                            'description' => $parts[2] ?? '',
                        ];
                    }, array_filter(array_map('trim', $rows)))),
                ],
            ]);
        }
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        $type = $this->input('type');

        $rules = [
            'type' => ['required', 'string', Rule::in([Page::TYPE_LEADER, Page::TYPE_VISION_MISSION])],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'items' => ['nullable', 'array'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['sometimes', 'boolean'],
        ];

        if ($type === Page::TYPE_LEADER) {
            $rules['subtitle'] = ['required', 'string', 'max:255'];
            $rules['body'] = ['required', 'string'];
            $rules['items.position'] = ['nullable', 'string', 'max:255'];
            $rules['items.quote'] = ['nullable', 'string'];
        }

        if ($type === Page::TYPE_VISION_MISSION) {
            $rules['body'] = ['required', 'string'];
            $rules['items.missions'] = ['required', 'array', 'min:1'];
            $rules['items.missions.*'] = ['required', 'string', 'max:1000'];
            $rules['items.values'] = ['nullable', 'array'];
            $rules['items.values.*.icon'] = ['required', 'string', 'max:50'];
            $rules['items.values.*.title'] = ['required', 'string', 'max:255'];
            $rules['items.values.*.description'] = ['nullable', 'string'];
        }

        return $rules;
    }
}
