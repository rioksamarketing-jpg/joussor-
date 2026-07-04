<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentProfileRequest;
use App\Http\Resources\ApplicationResource;
use App\Http\Resources\OpportunityResource;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\Certificate;
use App\Models\FileAttachment;
use App\Models\Internship;
use App\Models\Notification;
use App\Models\Opportunity;
use App\Models\Skill;
use App\Models\Workshop;
use App\Models\WorkshopRegistration;
use App\Services\AuditLogger;
use App\Services\MatchingScoreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    private function currentProfile()
    {
        return request()->user()->studentProfile()->with(['user', 'university', 'college', 'major', 'skills'])->firstOrFail();
    }

    public function dashboard(MatchingScoreService $matcher): JsonResponse
    {
        $profile = $this->currentProfile();
        $opportunities = Opportunity::with('provider', 'skills', 'majors')->where('status', 'published')->latest()->take(4)->get()
            ->each(fn ($item) => $item->matching_score = $matcher->score($profile, $item));

        return response()->json([
            'profile' => $profile,
            'statistics' => [
                'active_applications' => $profile->applications()->whereNotIn('status', ['rejected', 'withdrawn', 'completed'])->count(),
                'certificates' => $profile->certificates()->count(),
                'viewed_opportunities' => 12,
                'unread_messages' => 3,
            ],
            'suggested_opportunities' => OpportunityResource::collection($opportunities),
            'latest_application' => new ApplicationResource($profile->applications()->with('opportunity.provider', 'histories')->latest()->first()),
            'notifications' => request()->user()->notifications()->latest()->take(6)->get(),
        ]);
    }

    public function profile(): JsonResponse
    {
        return response()->json(['data' => $this->currentProfile()]);
    }

    public function updateProfile(StudentProfileRequest $request, AuditLogger $audit): JsonResponse
    {
        $profile = $this->currentProfile();
        $old = $profile->toArray();
        $profile->update($request->validated());
        $request->user()->update($request->only('phone'));
        $filled = collect(['city', 'gpa', 'academic_year', 'preferred_city', 'preferred_training_mode', 'preferred_sector'])
            ->filter(fn ($field) => filled($profile->{$field}))->count();
        $profile->update(['profile_completion_percentage' => min(100, 40 + ($filled * 10) + ($profile->skills()->count() ? 10 : 0))]);
        $audit->log('student_profile_updated', $profile, $old, $profile->fresh()->toArray());

        return response()->json(['data' => $profile->fresh(['user', 'skills'])]);
    }

    public function addSkill(Request $request, AuditLogger $audit): JsonResponse
    {
        $data = $request->validate(['skill_id' => ['required', 'exists:skills,id'], 'level' => ['nullable', 'string', 'max:50']]);
        $profile = $this->currentProfile();
        $profile->skills()->syncWithoutDetaching([$data['skill_id'] => ['level' => $data['level'] ?? 'متوسط']]);
        $audit->log('student_skill_added', Skill::find($data['skill_id']));

        return response()->json(['data' => $profile->fresh('skills')]);
    }

    public function removeSkill(Skill $skill, AuditLogger $audit): JsonResponse
    {
        $profile = $this->currentProfile();
        $profile->skills()->detach($skill->id);
        $audit->log('student_skill_removed', $skill);

        return response()->json(['message' => 'تم حذف المهارة']);
    }

    public function uploadFile(Request $request, AuditLogger $audit): JsonResponse
    {
        $request->validate(['file' => ['required', 'file', 'max:5120', 'mimes:pdf,doc,docx,jpg,jpeg,png']]);
        $uploaded = $request->file('file');
        $path = $uploaded->store('student-files');
        $file = FileAttachment::create([
            'uploaded_by' => $request->user()->id,
            'disk' => 'local',
            'path' => $path,
            'original_name' => $uploaded->getClientOriginalName(),
            'mime_type' => $uploaded->getMimeType(),
            'size' => $uploaded->getSize(),
        ]);
        $audit->log('file_uploaded', $file);

        return response()->json(['data' => $file], 201);
    }

    public function opportunities(Request $request, MatchingScoreService $matcher)
    {
        $profile = $this->currentProfile();
        $query = Opportunity::with('provider', 'skills', 'majors')->where('status', 'published')
            ->when($request->search, fn ($q, $v) => $q->where('title', 'like', "%{$v}%"))
            ->when($request->city, fn ($q, $v) => $q->where('city', $v))
            ->when($request->training_mode, fn ($q, $v) => $q->where('training_mode', $v));

        return OpportunityResource::collection($query->latest()->paginate(12)->through(function ($item) use ($profile, $matcher) {
            $item->matching_score = $matcher->score($profile, $item);
            return $item;
        }));
    }

    public function opportunity(Opportunity $opportunity, MatchingScoreService $matcher): OpportunityResource
    {
        abort_unless($opportunity->status === 'published', 404);
        $profile = $this->currentProfile();
        $opportunity->load('provider', 'skills', 'majors');
        $opportunity->matching_breakdown = $matcher->breakdown($profile, $opportunity);
        $opportunity->matching_score = $opportunity->matching_breakdown['total'];

        return new OpportunityResource($opportunity);
    }

    public function bookmark(Opportunity $opportunity): JsonResponse { return response()->json(['message' => 'تم حفظ الفرصة']); }
    public function unbookmark(Opportunity $opportunity): JsonResponse { return response()->json(['message' => 'تم إلغاء الحفظ']); }

    public function apply(Request $request, Opportunity $opportunity, MatchingScoreService $matcher, AuditLogger $audit): JsonResponse
    {
        $data = $request->validate([
            'cover_message' => ['nullable', 'string', 'max:2000'],
            'cv_file_id' => ['nullable', 'exists:file_attachments,id'],
            'university_letter_file_id' => ['nullable', 'exists:file_attachments,id'],
            'accept_terms' => ['accepted'],
        ]);
        $profile = $this->currentProfile();
        $application = Application::create([
            ...$data,
            'student_profile_id' => $profile->id,
            'opportunity_id' => $opportunity->id,
            'status' => 'submitted',
            'matching_score' => $matcher->score($profile, $opportunity),
            'submitted_at' => now(),
        ]);
        ApplicationStatusHistory::create(['application_id' => $application->id, 'to_status' => 'submitted', 'changed_by' => request()->user()->id, 'note' => 'تم تقديم الطلب']);
        Notification::create(['user_id' => request()->user()->id, 'title' => 'تم إرسال طلبك', 'body' => $opportunity->title, 'type' => 'application_submitted']);
        $audit->log('application_submitted', $application);

        return response()->json(['data' => new ApplicationResource($application->load('opportunity.provider', 'histories'))], 201);
    }

    public function applications()
    {
        return ApplicationResource::collection($this->currentProfile()->applications()->with('opportunity.provider')->latest()->paginate(12));
    }

    public function application(Application $application): ApplicationResource
    {
        abort_unless($application->student_profile_id === $this->currentProfile()->id, 403);
        return new ApplicationResource($application->load('opportunity.provider', 'histories'));
    }

    public function withdraw(Application $application, AuditLogger $audit): JsonResponse
    {
        abort_unless($application->student_profile_id === $this->currentProfile()->id, 403);
        abort_if(in_array($application->status, ['accepted', 'training_started', 'completed', 'evaluated'], true), 422, 'لا يمكن الانسحاب في هذه المرحلة');
        $old = $application->status;
        $application->update(['status' => 'withdrawn']);
        ApplicationStatusHistory::create(['application_id' => $application->id, 'from_status' => $old, 'to_status' => 'withdrawn', 'changed_by' => request()->user()->id, 'note' => 'انسحاب الطالب']);
        $audit->log('application_withdrawn', $application, ['status' => $old], ['status' => 'withdrawn']);

        return response()->json(['data' => new ApplicationResource($application->fresh('histories'))]);
    }

    public function readiness(): JsonResponse
    {
        return response()->json([
            'score' => $this->currentProfile()->readiness_score,
            'programs' => \App\Models\ReadinessProgram::with('workshops.registrations')->get(),
            'assessments' => \App\Models\Assessment::where('student_profile_id', $this->currentProfile()->id)->get(),
        ]);
    }

    public function registerWorkshop(Workshop $workshop, AuditLogger $audit): JsonResponse
    {
        $registration = WorkshopRegistration::firstOrCreate(['workshop_id' => $workshop->id, 'student_profile_id' => $this->currentProfile()->id]);
        $audit->log('workshop_registered', $registration);
        return response()->json(['data' => $registration]);
    }

    public function certificates()
    {
        return response()->json(['data' => $this->currentProfile()->certificates()->latest()->get()]);
    }

    public function certificate(Certificate $certificate): JsonResponse
    {
        abort_unless($certificate->student_profile_id === $this->currentProfile()->id, 403);
        return response()->json(['data' => $certificate->load('internship.opportunity.provider')]);
    }

    public function evaluate(Request $request, Internship $internship, AuditLogger $audit): JsonResponse
    {
        abort_unless($internship->student_profile_id === $this->currentProfile()->id, 403);
        $data = $request->validate(['rating' => ['required', 'integer', 'min:1', 'max:5'], 'comments' => ['nullable', 'string'], 'skills_score' => ['nullable', 'integer'], 'communication_score' => ['nullable', 'integer'], 'discipline_score' => ['nullable', 'integer']]);
        $evaluation = $internship->evaluations()->create([...$data, 'evaluator_user_id' => request()->user()->id, 'evaluator_role' => 'student', 'submitted_at' => now()]);
        $audit->log('evaluation_submitted', $evaluation);

        return response()->json(['data' => $evaluation], 201);
    }
}
