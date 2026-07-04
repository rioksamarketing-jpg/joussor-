<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'status_label' => config('joussor.application_statuses.'.$this->status, $this->status),
            'matching_score' => $this->matching_score,
            'cover_message' => $this->cover_message,
            'submitted_at' => $this->submitted_at,
            'reviewed_at' => $this->reviewed_at,
            'accepted_at' => $this->accepted_at,
            'student_profile' => $this->whenLoaded('studentProfile'),
            'opportunity' => $this->whenLoaded('opportunity'),
            'histories' => $this->whenLoaded('histories'),
        ];
    }
}
