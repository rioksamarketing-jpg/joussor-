<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'national_id', 'university_id', 'college_id', 'major_id', 'student_number', 'gpa', 'academic_year', 'city', 'gender', 'bio', 'profile_completion_percentage', 'readiness_score', 'preferred_city', 'preferred_training_mode', 'preferred_sector'];

    protected function casts(): array
    {
        return ['gpa' => 'decimal:2', 'profile_completion_percentage' => 'integer', 'readiness_score' => 'integer'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function university() { return $this->belongsTo(University::class); }
    public function college() { return $this->belongsTo(College::class); }
    public function major() { return $this->belongsTo(Major::class); }
    public function skills() { return $this->belongsToMany(Skill::class, 'student_skills')->withPivot('level')->withTimestamps(); }
    public function applications() { return $this->hasMany(Application::class); }
    public function certificates() { return $this->hasMany(Certificate::class); }
    public function internships() { return $this->hasMany(Internship::class); }
}
