<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = ['student_profile_id', 'internship_id', 'workshop_id', 'title', 'issuer', 'hours', 'verification_code', 'issued_at', 'status', 'pdf_path'];

    protected function casts(): array
    {
        return ['issued_at' => 'datetime'];
    }

    public function studentProfile() { return $this->belongsTo(StudentProfile::class); }
    public function internship() { return $this->belongsTo(Internship::class); }
}
