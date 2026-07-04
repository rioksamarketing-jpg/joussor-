<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OpportunityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'city' => $this->city,
            'training_mode' => $this->training_mode,
            'duration_months' => $this->duration_months,
            'seats' => $this->seats,
            'monthly_reward' => $this->monthly_reward,
            'application_deadline' => $this->application_deadline,
            'start_date' => $this->start_date,
            'status' => $this->status,
            'provider' => $this->whenLoaded('provider'),
            'skills' => $this->whenLoaded('skills'),
            'majors' => $this->whenLoaded('majors'),
            'matching_score' => $this->when(isset($this->matching_score), $this->matching_score),
            'matching_breakdown' => $this->when(isset($this->matching_breakdown), $this->matching_breakdown),
        ];
    }
}
