<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentProfileRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->role === 'student'; }

    public function rules(): array
    {
        return [
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1500'],
            'gpa' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'academic_year' => ['nullable', 'string', 'max:120'],
            'preferred_city' => ['nullable', 'string', 'max:120'],
            'preferred_training_mode' => ['nullable', 'string', 'max:120'],
            'preferred_sector' => ['nullable', 'string', 'max:120'],
        ];
    }
}
