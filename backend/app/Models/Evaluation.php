<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = ['internship_id', 'evaluator_user_id', 'evaluator_role', 'rating', 'skills_score', 'communication_score', 'discipline_score', 'comments', 'submitted_at'];

    protected function casts(): array
    {
        return ['submitted_at' => 'datetime'];
    }
}
