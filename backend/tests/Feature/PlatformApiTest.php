<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Certificate;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_student_can_login(): void
    {
        $this->postJson('/api/auth/login', [
            'email' => 'student1@joussor.test',
            'password' => 'password',
            'role' => 'student',
        ])->assertOk()->assertJsonStructure(['token', 'user', 'redirect_to']);
    }

    public function test_role_access_is_enforced(): void
    {
        $student = User::where('email', 'student1@joussor.test')->first();
        $this->actingAs($student, 'sanctum')->getJson('/api/admin/dashboard')->assertForbidden();
    }

    public function test_student_can_list_opportunities(): void
    {
        $student = User::where('email', 'student1@joussor.test')->first();
        $this->actingAs($student, 'sanctum')->getJson('/api/student/opportunities')->assertOk()->assertJsonStructure(['data']);
    }

    public function test_student_can_submit_application(): void
    {
        $student = User::where('email', 'student1@joussor.test')->first();
        $opportunity = Opportunity::whereDoesntHave('applications', fn ($query) => $query->where('student_profile_id', $student->studentProfile->id))->first();

        $this->actingAs($student, 'sanctum')->postJson("/api/student/opportunities/{$opportunity->id}/apply", [
            'cover_message' => 'رسالة تقديم اختبارية',
            'accept_terms' => true,
        ])->assertCreated()->assertJsonPath('data.status', 'submitted');
    }

    public function test_admin_can_change_application_status(): void
    {
        $admin = User::where('email', 'admin@joussor.test')->first();
        $application = Application::first();

        $this->actingAs($admin, 'sanctum')->postJson("/api/admin/applications/{$application->id}/change-status", [
            'status' => 'under_review',
            'note' => 'اختبار تغيير الحالة',
        ])->assertOk()->assertJsonPath('data.status', 'under_review');
    }

    public function test_certificate_verification_is_public(): void
    {
        $certificate = Certificate::first();
        $this->getJson("/api/certificates/verify/{$certificate->verification_code}")->assertOk()->assertJsonPath('data.verification_code', $certificate->verification_code);
    }

    public function test_audit_log_is_created_on_login(): void
    {
        $this->postJson('/api/auth/login', ['email' => 'student1@joussor.test', 'password' => 'password']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user_login']);
    }
}
