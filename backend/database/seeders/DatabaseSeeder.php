<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\Assessment;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\College;
use App\Models\Conversation;
use App\Models\Evaluation;
use App\Models\ImpactMetric;
use App\Models\Internship;
use App\Models\Major;
use App\Models\Opportunity;
use App\Models\Partner;
use App\Models\ReadinessProgram;
use App\Models\Skill;
use App\Models\StudentProfile;
use App\Models\SystemSetting;
use App\Models\TrainingProvider;
use App\Models\University;
use App\Models\User;
use App\Models\Workshop;
use App\Services\CertificateService;
use App\Services\MatchingScoreService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $super = User::create(['name' => 'مدير النظام الأعلى', 'email' => 'super@joussor.test', 'password' => $password, 'role' => 'super_admin', 'status' => 'active', 'phone' => '0500000001']);
        $admin = User::create(['name' => 'مدير منصة جسور', 'email' => 'admin@joussor.test', 'password' => $password, 'role' => 'admin', 'status' => 'active', 'phone' => '0500000002']);
        $providerUser = User::create(['name' => 'مسؤول جهة تدريب', 'email' => 'provider@joussor.test', 'password' => $password, 'role' => 'provider_admin', 'status' => 'active']);
        $universityUser = User::create(['name' => 'منسق جامعة', 'email' => 'university@joussor.test', 'password' => $password, 'role' => 'university_coordinator', 'status' => 'active']);
        $partnerUser = User::create(['name' => 'شريك أثر', 'email' => 'partner@joussor.test', 'password' => $password, 'role' => 'partner', 'status' => 'active']);
        User::create(['name' => 'فريق الدعم', 'email' => 'support@joussor.test', 'password' => $password, 'role' => 'support', 'status' => 'active']);

        $universities = collect([
            University::create(['name' => 'جامعة المستقبل التطبيقية', 'city' => 'الرياض', 'status' => 'active']),
            University::create(['name' => 'كلية الريادة التقنية', 'city' => 'جدة', 'status' => 'active']),
        ]);

        $collegeA = College::create(['university_id' => $universities[0]->id, 'name' => 'كلية الحاسب والمعلومات']);
        $collegeB = College::create(['university_id' => $universities[0]->id, 'name' => 'كلية إدارة الأعمال']);
        $collegeC = College::create(['university_id' => $universities[1]->id, 'name' => 'كلية الهندسة']);

        $majors = collect([
            Major::create(['college_id' => $collegeA->id, 'name' => 'علوم الحاسب']),
            Major::create(['college_id' => $collegeA->id, 'name' => 'نظم المعلومات']),
            Major::create(['college_id' => $collegeB->id, 'name' => 'إدارة أعمال']),
            Major::create(['college_id' => $collegeC->id, 'name' => 'هندسة برمجيات']),
        ]);

        $skills = collect(['تحليل البيانات', 'تطوير واجهات أمامية (Frontend)', 'إدارة المشاريع', 'كتابة التقارير', 'تصميم تجربة المستخدم', 'SQL', 'التسويق الرقمي', 'خدمة العملاء'])
            ->map(fn ($name) => Skill::create(['name' => $name]));

        $students = collect([
            ['name' => 'أحمد محمد', 'email' => 'student1@joussor.test', 'major' => 0, 'city' => 'الرياض', 'gpa' => 4.35, 'readiness' => 86],
            ['name' => 'سارة العتيبي', 'email' => 'student2@joussor.test', 'major' => 3, 'city' => 'جدة', 'gpa' => 4.10, 'readiness' => 78],
            ['name' => 'نورة المنصور', 'email' => 'student3@joussor.test', 'major' => 2, 'city' => 'الدمام', 'gpa' => 3.72, 'readiness' => 71],
        ])->map(function ($student, $index) use ($password, $universities, $majors, $skills) {
            $user = User::create(['name' => $student['name'], 'email' => $student['email'], 'password' => $password, 'role' => 'student', 'status' => 'active', 'phone' => '055000000'.$index]);
            $profile = StudentProfile::create([
                'user_id' => $user->id,
                'university_id' => $universities[$index % 2]->id,
                'college_id' => $majors[$student['major']]->college_id,
                'major_id' => $majors[$student['major']]->id,
                'student_number' => 'S-2026-00'.($index + 1),
                'gpa' => $student['gpa'],
                'academic_year' => 'السنة الرابعة',
                'city' => $student['city'],
                'gender' => $index === 0 ? 'ذكر' : 'أنثى',
                'bio' => 'طالب مهتم بتطوير المهارات المهنية والانضمام إلى تجربة تدريب تعاوني نوعية.',
                'profile_completion_percentage' => 82 + $index * 4,
                'readiness_score' => $student['readiness'],
                'preferred_city' => $student['city'],
                'preferred_training_mode' => $index === 1 ? 'هجين' : 'حضوري',
                'preferred_sector' => $index === 2 ? 'الأعمال' : 'التقنية',
            ]);
            $profile->skills()->sync([
                $skills[$index]->id => ['level' => 'متقدم'],
                $skills[($index + 1) % $skills->count()]->id => ['level' => 'متوسط'],
                $skills[5]->id => ['level' => 'متوسط'],
            ]);
            return $profile;
        });

        $providers = collect([
            TrainingProvider::create(['name' => 'شركة تقنية وطنية', 'sector' => 'التقنية', 'city' => 'الرياض', 'description' => 'جهة تدريب تقدم مسارات عملية في المنتجات الرقمية.', 'status' => 'approved', 'contact_name' => $providerUser->name, 'contact_email' => $providerUser->email, 'contact_phone' => '0110000001']),
            TrainingProvider::create(['name' => 'مؤسسة مالية رقمية', 'sector' => 'المالية', 'city' => 'جدة', 'description' => 'برامج تدريب في التحليل والعمليات الرقمية.', 'status' => 'approved', 'contact_name' => 'هند الصالح', 'contact_email' => 'finance-provider@joussor.test']),
            TrainingProvider::create(['name' => 'حاضنة ابتكار', 'sector' => 'ريادة الأعمال', 'city' => 'الدمام', 'description' => 'بيئة تدريب للمشاريع الناشئة وتجارب المستخدم.', 'status' => 'approved', 'contact_name' => 'عبدالله الحربي', 'contact_email' => 'innovation-provider@joussor.test']),
        ]);

        $opportunities = collect([
            ['title' => 'متدرب تحليل بيانات', 'provider' => 0, 'city' => 'الرياض', 'mode' => 'حضوري', 'duration' => 4, 'reward' => 2500, 'skills' => [0, 5], 'majors' => [0, 1]],
            ['title' => 'مطور واجهات أمامية (Frontend)', 'provider' => 0, 'city' => 'الرياض', 'mode' => 'هجين', 'duration' => 6, 'reward' => 3000, 'skills' => [1, 4], 'majors' => [0, 3]],
            ['title' => 'متدرب إدارة مشاريع', 'provider' => 1, 'city' => 'جدة', 'mode' => 'حضوري', 'duration' => 3, 'reward' => 2000, 'skills' => [2, 3], 'majors' => [2]],
            ['title' => 'أخصائي تجربة مستخدم مبتدئ', 'provider' => 2, 'city' => 'الدمام', 'mode' => 'عن بعد', 'duration' => 5, 'reward' => 1800, 'skills' => [4, 3], 'majors' => [0, 3]],
            ['title' => 'متدرب تسويق رقمي', 'provider' => 1, 'city' => 'جدة', 'mode' => 'هجين', 'duration' => 4, 'reward' => 2200, 'skills' => [6, 3], 'majors' => [2]],
            ['title' => 'محلل عمليات', 'provider' => 1, 'city' => 'الرياض', 'mode' => 'حضوري', 'duration' => 6, 'reward' => 2600, 'skills' => [0, 2], 'majors' => [1, 2]],
            ['title' => 'متدرب خدمة عملاء رقمية', 'provider' => 2, 'city' => 'الدمام', 'mode' => 'عن بعد', 'duration' => 3, 'reward' => 1500, 'skills' => [7, 3], 'majors' => [2]],
            ['title' => 'مساعد منتجات رقمية', 'provider' => 0, 'city' => 'الرياض', 'mode' => 'هجين', 'duration' => 5, 'reward' => 2800, 'skills' => [1, 2, 4], 'majors' => [0, 3]],
        ])->map(function ($item) use ($providers, $skills, $majors, $admin) {
            $opportunity = Opportunity::create([
                'training_provider_id' => $providers[$item['provider']]->id,
                'title' => $item['title'],
                'description' => 'فرصة تدريب تعاوني عملية تشمل مهام واضحة، إشراف مهني، ومخرجات قابلة للقياس.',
                'city' => $item['city'],
                'training_mode' => $item['mode'],
                'duration_months' => $item['duration'],
                'seats' => 5,
                'monthly_reward' => $item['reward'],
                'application_deadline' => now()->addDays(30),
                'start_date' => now()->addMonths(2),
                'status' => 'published',
                'created_by' => $admin->id,
            ]);
            $opportunity->skills()->sync(collect($item['skills'])->map(fn ($i) => $skills[$i]->id));
            $opportunity->majors()->sync(collect($item['majors'])->map(fn ($i) => $majors[$i]->id));
            return $opportunity;
        });

        $matcher = app(MatchingScoreService::class);
        $statuses = ['submitted', 'under_review', 'eligible', 'shortlisted', 'interview', 'accepted', 'rejected', 'training_started', 'completed', 'evaluated'];
        foreach ($statuses as $index => $status) {
            $student = $students[$index % $students->count()];
            $opportunity = $opportunities[$index % $opportunities->count()];
            $application = Application::create([
                'student_profile_id' => $student->id,
                'opportunity_id' => $opportunity->id,
                'status' => $status,
                'matching_score' => $matcher->score($student, $opportunity),
                'cover_message' => 'أرغب في الانضمام لهذه الفرصة لاكتساب خبرة عملية مرتبطة بتخصصي.',
                'reviewed_by' => $admin->id,
                'submitted_at' => now()->subDays(20 - $index),
                'reviewed_at' => now()->subDays(15 - $index),
                'accepted_at' => in_array($status, ['accepted', 'training_started', 'completed', 'evaluated'], true) ? now()->subDays(8) : null,
            ]);
            ApplicationStatusHistory::create(['application_id' => $application->id, 'to_status' => 'submitted', 'changed_by' => $student->user_id, 'note' => 'تم تقديم الطلب', 'created_at' => $application->submitted_at]);
            if ($status !== 'submitted') {
                ApplicationStatusHistory::create(['application_id' => $application->id, 'from_status' => 'submitted', 'to_status' => $status, 'changed_by' => $admin->id, 'note' => 'تحديث حالة تجريبي', 'created_at' => now()->subDays(12 - $index)]);
            }
        }

        $completedApplication = Application::where('status', 'completed')->first() ?? Application::where('status', 'evaluated')->first();
        $internship = Internship::create([
            'application_id' => $completedApplication->id,
            'student_profile_id' => $completedApplication->student_profile_id,
            'training_provider_id' => $completedApplication->opportunity->training_provider_id,
            'opportunity_id' => $completedApplication->opportunity_id,
            'supervisor_name' => 'مشرف التدريب',
            'supervisor_email' => 'supervisor@joussor.test',
            'start_date' => now()->subMonths(4),
            'end_date' => now()->subDays(10),
            'status' => 'completed',
            'completion_percentage' => 100,
        ]);

        $program = ReadinessProgram::create(['title' => 'برنامج الجاهزية المهنية', 'description' => 'ورش عملية لرفع جاهزية الطلاب قبل التدريب.', 'status' => 'active']);
        foreach (['كتابة السيرة الذاتية', 'مهارات المقابلة', 'التواصل المهني'] as $i => $title) {
            Workshop::create(['readiness_program_id' => $program->id, 'title' => $title, 'description' => 'ورشة تفاعلية ضمن برنامج الجاهزية.', 'date' => now()->addDays(7 + $i * 3), 'start_time' => '10:00', 'end_time' => '12:00', 'location' => 'منصة جسور', 'mode' => $i === 1 ? 'عن بعد' : 'حضوري', 'status' => 'open']);
        }
        Assessment::create(['student_profile_id' => $students[0]->id, 'type' => 'pre', 'score' => 68, 'answers' => ['readiness' => 'جيد'], 'submitted_at' => now()->subMonth()]);
        Assessment::create(['student_profile_id' => $students[0]->id, 'type' => 'post', 'score' => 88, 'answers' => ['readiness' => 'متقدم'], 'submitted_at' => now()->subDays(5)]);

        $certificateService = app(CertificateService::class);
        Certificate::create(['student_profile_id' => $internship->student_profile_id, 'internship_id' => $internship->id, 'title' => 'شهادة إتمام تدريب تعاوني', 'issuer' => 'جسور للتدريب التعاوني', 'hours' => 480, 'verification_code' => $certificateService->makeVerificationCode(), 'issued_at' => now(), 'status' => 'issued']);
        Certificate::create(['student_profile_id' => $students[0]->id, 'workshop_id' => Workshop::first()->id, 'title' => 'شهادة برنامج الجاهزية', 'issuer' => 'جسور للتدريب التعاوني', 'hours' => 12, 'verification_code' => $certificateService->makeVerificationCode(), 'issued_at' => now(), 'status' => 'issued']);
        Evaluation::create(['internship_id' => $internship->id, 'evaluator_user_id' => $students[0]->user_id, 'evaluator_role' => 'student', 'rating' => 5, 'skills_score' => 90, 'communication_score' => 88, 'discipline_score' => 92, 'comments' => 'تجربة تدريبية منظمة ومفيدة.', 'submitted_at' => now()]);

        $partner = Partner::create(['user_id' => $partnerUser->id, 'name' => 'مبادرة دعم التدريب', 'sponsorship_type' => 'رعاية فرص تدريب', 'status' => 'active']);
        foreach ([['total_beneficiaries', 340], ['total_training_hours', 12800], ['supported_opportunities', 42], ['completion_rate', 84]] as [$key, $value]) {
            ImpactMetric::create(['partner_id' => $partner->id, 'metric_key' => $key, 'metric_value' => $value, 'period' => now()->format('Y'), 'metadata' => ['city' => 'متعدد']]);
        }

        $conversation = Conversation::create(['title' => 'استفسار عن حالة الطلب', 'type' => 'student_admin']);
        $conversation->participants()->sync([$students[0]->user_id, $admin->id]);
        $conversation->messages()->create(['sender_id' => $students[0]->user_id, 'body' => 'مرحباً، أرغب بمعرفة الخطوة القادمة في طلبي.']);
        $conversation->messages()->create(['sender_id' => $admin->id, 'body' => 'أهلاً بك، طلبك حالياً تحت المراجعة وسيتم إشعارك قريباً.']);

        foreach (['application_status_changed', 'opportunity_approved', 'certificate_issued', 'report_export'] as $action) {
            AuditLog::create(['user_id' => $admin->id, 'action' => $action, 'new_values' => ['demo' => true], 'ip_address' => '127.0.0.1', 'user_agent' => 'Seeder', 'created_at' => now()]);
        }

        foreach (['platform_name' => 'جسور للتدريب التعاوني', 'default_file_max_mb' => '5', 'notifications_enabled' => 'true'] as $key => $value) {
            SystemSetting::create(['key' => $key, 'value' => $value, 'type' => 'string']);
        }
    }
}
