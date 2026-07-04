<?php

namespace App\Services;

use App\Models\Opportunity;
use App\Models\StudentProfile;

class MatchingScoreService
{
    public function breakdown(StudentProfile $student, Opportunity $opportunity): array
    {
        $opportunity->loadMissing('majors', 'skills');
        $student->loadMissing('skills');

        $major = $opportunity->majors->contains('id', $student->major_id) ? 30 : 0;
        $skillIds = $student->skills->pluck('id');
        $requiredSkillIds = $opportunity->skills->pluck('id');
        $skillRatio = $requiredSkillIds->count() ? $requiredSkillIds->intersect($skillIds)->count() / $requiredSkillIds->count() : 1;
        $skills = (int) round($skillRatio * 25);
        $city = $student->preferred_city && $student->preferred_city === $opportunity->city ? 15 : 0;
        $mode = $student->preferred_training_mode && $student->preferred_training_mode === $opportunity->training_mode ? 10 : 0;
        $gpa = (float) $student->gpa >= 3.0 ? 10 : 5;
        $readiness = min(10, (int) round(($student->readiness_score ?? 0) / 10));

        return [
            'major' => $major,
            'skills' => $skills,
            'city' => $city,
            'training_mode' => $mode,
            'gpa' => $gpa,
            'readiness' => $readiness,
            'total' => $major + $skills + $city + $mode + $gpa + $readiness,
        ];
    }

    public function score(StudentProfile $student, Opportunity $opportunity): int
    {
        return (int) $this->breakdown($student, $opportunity)['total'];
    }
}
