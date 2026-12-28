<?php

namespace App\Http\Requests\Admin;

use App\Models\LabSchedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LabScheduleRequest extends FormRequest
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
            'laboratory_id' => ['required', 'integer', 'exists:laboratories,id'],
            'activity' => ['required', 'string', 'max:255'],
            'borrower' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'start_time' => ['nullable', 'regex:/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/'],
            'end_time' => ['nullable', 'regex:/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/'],
            'status' => ['required', 'string', Rule::in([
                LabSchedule::STATUS_PENDING,
                LabSchedule::STATUS_APPROVED,
                LabSchedule::STATUS_REJECTED,
            ])],
            'notes' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'start_time.regex' => 'Format waktu mulai tidak valid (HH:MM).',
            'end_time.regex' => 'Format waktu selesai tidak valid (HH:MM).',
        ];
    }
}
