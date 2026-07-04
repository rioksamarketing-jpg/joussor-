<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    protected $fillable = ['readiness_program_id', 'title', 'description', 'date', 'start_time', 'end_time', 'location', 'mode', 'status'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function readinessProgram() { return $this->belongsTo(ReadinessProgram::class); }
    public function registrations() { return $this->hasMany(WorkshopRegistration::class); }
}
