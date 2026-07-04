<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkshopRegistration extends Model
{
    protected $fillable = ['workshop_id', 'student_profile_id', 'status', 'attended', 'score'];

    protected function casts(): array
    {
        return ['attended' => 'boolean'];
    }
}
