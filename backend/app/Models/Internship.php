<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Internship extends Model
{
    use HasFactory;

    protected $fillable = ['application_id', 'student_profile_id', 'training_provider_id', 'opportunity_id', 'supervisor_name', 'supervisor_email', 'start_date', 'end_date', 'status', 'completion_percentage'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function application() { return $this->belongsTo(Application::class); }
    public function studentProfile() { return $this->belongsTo(StudentProfile::class); }
    public function provider() { return $this->belongsTo(TrainingProvider::class, 'training_provider_id'); }
    public function opportunity() { return $this->belongsTo(Opportunity::class); }
    public function evaluations() { return $this->hasMany(Evaluation::class); }
}
