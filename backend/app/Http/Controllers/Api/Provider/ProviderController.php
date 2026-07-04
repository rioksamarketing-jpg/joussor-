<?php

namespace App\Http\Controllers\Api\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\OpportunityRequest;
use App\Http\Resources\ApplicationResource;
use App\Http\Resources\OpportunityResource;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\Internship;
use App\Models\Opportunity;
use App\Models\TrainingProvider;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    private function provider(): TrainingProvider
    {
        return TrainingProvider::where('contact_email', request()->user()->email)->firstOrFail();
    }

    public function dashboard(): JsonResponse
    {
        $provider = $this->provider();
        $opportunityIds = $provider->opportunities()->pluck('id');

        return response()->json([
            'provider' => $provider,
            'statistics' => [
                'active_opportunities' => $provider->opportunities()->where('status', 'published')->count(),
                'total_applicants' => Application::whereIn('opportunity_id', $opportunityIds)->count(),
                'new_candidates' => Application::whereIn('opportunity_id', $opportunityIds)->where('status', 'submitted')->count(),
                'accepted_interns' => Application::whereIn('opportunity_id', $opportunityIds)->where('status', 'accepted')->count(),
            ],
            'recent_candidates' => ApplicationResource::collection(Application::with('studentProfile.user', 'opportunity')->whereIn('opportunity_id', $opportunityIds)->latest()->take(8)->get()),
        ]);
    }

    public function opportunities()
    {
        return OpportunityResource::collection($this->provider()->opportunities()->with('skills', 'majors')->latest()->paginate(12));
    }

    public function storeOpportunity(OpportunityRequest $request, AuditLogger $audit): JsonResponse
    {
        $opportunity = $this->provider()->opportunities()->create([
            ...$request->safe()->except(['skill_ids', 'major_ids']),
            'created_by' => $request->user()->id,
            'status' => $request->input('status', 'pending_review'),
        ]);
        $opportunity->skills()->sync($request->input('skill_ids', []));
        $opportunity->majors()->sync($request->input('major_ids', []));
        $audit->log('opportunity_created', $opportunity);

        return response()->json(['data' => new OpportunityResource($opportunity->load('provider', 'skills', 'majors'))], 201);
    }

    public function showOpportunity(Opportunity $opportunity): OpportunityResource
    {
        $this->authorizeProviderOpportunity($opportunity);
        return new OpportunityResource($opportunity->load('provider', 'skills', 'majors'));
    }

    public function updateOpportunity(OpportunityRequest $request, Opportunity $opportunity, AuditLogger $audit): OpportunityResource
    {
        $this->authorizeProviderOpportunity($opportunity);
        $old = $opportunity->toArray();
        $opportunity->update($request->safe()->except(['skill_ids', 'major_ids']));
        if ($request->has('skill_ids')) $opportunity->skills()->sync($request->input('skill_ids', []));
        if ($request->has('major_ids')) $opportunity->majors()->sync($request->input('major_ids', []));
        $audit->log('opportunity_updated', $opportunity, $old, $opportunity->fresh()->toArray());

        return new OpportunityResource($opportunity->fresh(['provider', 'skills', 'majors']));
    }

    public function candidates(Opportunity $opportunity)
    {
        $this->authorizeProviderOpportunity($opportunity);
        return ApplicationResource::collection($opportunity->applications()->with('studentProfile.user', 'studentProfile.university', 'studentProfile.skills')->latest()->paginate(20));
    }

    public function accept(Application $application, AuditLogger $audit): JsonResponse
    {
        $this->authorizeProviderOpportunity($application->opportunity);
        return $this->changeStatus($application, 'accepted', 'candidate_accepted', $audit);
    }

    public function reject(Application $application, AuditLogger $audit): JsonResponse
    {
        $this->authorizeProviderOpportunity($application->opportunity);
        return $this->changeStatus($application, 'rejected', 'candidate_rejected', $audit);
    }

    public function scheduleInterview(Request $request, Application $application, AuditLogger $audit): JsonResponse
    {
        $this->authorizeProviderOpportunity($application->opportunity);
        $request->validate(['note' => ['nullable', 'string', 'max:1000']]);
        return $this->changeStatus($application, 'interview', 'interview_scheduled', $audit, $request->input('note', 'تم تحديد مقابلة'));
    }

    public function evaluateInternship(Request $request, Internship $internship, AuditLogger $audit): JsonResponse
    {
        abort_unless($internship->training_provider_id === $this->provider()->id, 403);
        $data = $request->validate(['rating' => ['required', 'integer', 'min:1', 'max:5'], 'skills_score' => ['nullable', 'integer'], 'communication_score' => ['nullable', 'integer'], 'discipline_score' => ['nullable', 'integer'], 'comments' => ['nullable', 'string']]);
        $evaluation = $internship->evaluations()->create([...$data, 'evaluator_user_id' => $request->user()->id, 'evaluator_role' => 'provider_admin', 'submitted_at' => now()]);
        $audit->log('evaluation_submitted', $evaluation);

        return response()->json(['data' => $evaluation], 201);
    }

    private function changeStatus(Application $application, string $status, string $action, AuditLogger $audit, ?string $note = null): JsonResponse
    {
        $old = $application->status;
        $application->update(['status' => $status, 'provider_decision_by' => request()->user()->id, 'accepted_at' => $status === 'accepted' ? now() : $application->accepted_at]);
        ApplicationStatusHistory::create(['application_id' => $application->id, 'from_status' => $old, 'to_status' => $status, 'changed_by' => request()->user()->id, 'note' => $note]);
        $audit->log($action, $application, ['status' => $old], ['status' => $status]);

        return response()->json(['data' => new ApplicationResource($application->fresh(['studentProfile.user', 'opportunity', 'histories']))]);
    }

    private function authorizeProviderOpportunity(Opportunity $opportunity): void
    {
        abort_unless($opportunity->training_provider_id === $this->provider()->id, 403);
    }
}
