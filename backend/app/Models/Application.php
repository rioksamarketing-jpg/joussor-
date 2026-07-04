<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = ['student_profile_id', 'opportunity_id', 'status', 'matching_score', 'cover_message', 'cv_file_id', 'university_letter_file_id', 'reviewed_by', 'provider_decision_by', 'submitted_at', 'reviewed_at', 'accepted_at'];

    protected function casts(): array
    {
        return ['submitted_at' => 'datetime', 'reviewed_at' => 'datetime', 'accepted_at' => 'datetime'];
    }

    public function studentProfile() { return $this->belongsTo(StudentProfile::class); }
    public function opportunity() { return $this->belongsTo(Opportunity::class); }
    public function histories() { return $this->hasMany(ApplicationStatusHistory::class); }
    public function internship() { return $this->hasOne(Internship::class); }
    public function cvFile() { return $this->belongsTo(FileAttachment::class, 'cv_file_id'); }
    public function universityLetterFile() { return $this->belongsTo(FileAttachment::class, 'university_letter_file_id'); }
}
