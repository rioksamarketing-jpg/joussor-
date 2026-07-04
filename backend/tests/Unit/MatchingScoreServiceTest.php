<?php

namespace Tests\Unit;

use App\Models\Opportunity;
use App\Models\StudentProfile;
use App\Services\MatchingScoreService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MatchingScoreServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_matching_score_is_between_zero_and_one_hundred(): void
    {
        $this->seed();
        $score = app(MatchingScoreService::class)->score(StudentProfile::first(), Opportunity::with('skills', 'majors')->first());
        $this->assertGreaterThanOrEqual(0, $score);
        $this->assertLessThanOrEqual(100, $score);
    }
}
