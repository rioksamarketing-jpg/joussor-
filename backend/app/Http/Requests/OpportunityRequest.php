<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OpportunityRequest extends FormRequest
{
    public function authorize(): bool { return in_array($this->user()?->role, ['provider_admin', 'admin', 'super_admin'], true); }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'city' => ['required', 'string', 'max:120'],
            'training_mode' => ['required', 'string', 'max:120'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:12'],
            'seats' => ['required', 'integer', 'min:1', 'max:500'],
            'monthly_reward' => ['nullable', 'numeric', 'min:0'],
            'application_deadline' => ['nullable', 'date'],
            'start_date' => ['nullable', 'date'],
            'status' => ['nullable', 'in:draft,pending_review,published,paused,closed,archived'],
            'skill_ids' => ['array'],
            'skill_ids.*' => ['integer', 'exists:skills,id'],
            'major_ids' => ['array'],
            'major_ids.*' => ['integer', 'exists:majors,id'],
        ];
    }
}
