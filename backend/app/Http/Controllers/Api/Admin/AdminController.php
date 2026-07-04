<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\AuditLog;
use App\Models\ImpactMetric;
use App\Models\Opportunity;
use App\Models\StudentProfile;
use App\Models\SystemSetting;
use App\Models\TrainingProvider;
use App\Models\University;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard(): JsonResponse
    {
        return response()->json([
            'statistics' => [
                'total_students' => StudentProfile::count(),
                'total_opportunities' => Opportunity::count(),
                'total_providers' => TrainingProvider::count(),
                'completion_rate' => 82,
                'new_applications' => Application::whereDate('created_at', today())->count(),
            ],
            'latest_applications' => ApplicationResource::collection(Application::with('studentProfile.user', 'opportunity.provider')->latest()->take(8)->get()),
            'charts' => [
                'applications_by_status' => Application::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
                'opportunities_by_status' => Opportunity::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            ],
        ]);
    }

    public function users() { return User::latest()->paginate(20); }

    public function storeUser(Request $request, AuditLogger $audit): JsonResponse
    {
        $data = $request->validate(['name' => ['required'], 'email' => ['required', 'email', 'unique:users,email'], 'password' => ['required', 'min:8'], 'phone' => ['nullable'], 'role' => ['required', 'in:super_admin,admin,student,provider_admin,university_coordinator,partner,support'], 'status' => ['nullable']]);
        $user = User::create([...$data, 'password' => Hash::make($data['password']), 'status' => $data['status'] ?? 'active']);
        $audit->log('user_created', $user);
        return response()->json(['data' => $user], 201);
    }

    public function updateUser(Request $request, User $user, AuditLogger $audit): JsonResponse
    {
        $data = $request->validate(['name' => ['sometimes'], 'phone' => ['nullable'], 'role' => ['sometimes', 'in:super_admin,admin,student,provider_admin,university_coordinator,partner,support'], 'status' => ['sometimes', 'in:active,inactive,pending,blocked']]);
        $old = $user->toArray();
        $user->update($data);
        $audit->log('user_updated', $user, $old, $user->fresh()->toArray());
        return response()->json(['data' => $user->fresh()]);
    }

    public function students() { return StudentProfile::with('user', 'university', 'major')->latest()->paginate(20); }
    public function providers() { return TrainingProvider::withCount('opportunities')->latest()->paginate(20); }
    public function universities() { return University::withCount('studentProfiles', 'colleges')->latest()->paginate(20); }
    public function opportunities() { return Opportunity::with('provider', 'majors', 'skills')->latest()->paginate(20); }
    public function applications() { return ApplicationResource::collection(Application::with('studentProfile.user', 'opportunity.provider')->latest()->paginate(20)); }
    public function application(Application $application): ApplicationResource { return new ApplicationResource($application->load('studentProfile.user', 'opportunity.provider', 'histories')); }
    public function reports(): JsonResponse { return response()->json(['data' => ['impact' => ImpactMetric::all(), 'applications_by_status' => Application::selectRaw('status, count(*) as total')->groupBy('status')->get()]]); }
    public function auditLogs() { return AuditLog::with('user')->latest('created_at')->paginate(30); }
    public function settings(): JsonResponse { return response()->json(['data' => SystemSetting::pluck('value', 'key')]); }

    public function storeProvider(Request $request, AuditLogger $audit): JsonResponse
    {
        $provider = TrainingProvider::create($request->validate(['name' => ['required'], 'sector' => ['nullable'], 'city' => ['nullable'], 'description' => ['nullable'], 'website' => ['nullable'], 'status' => ['nullable'], 'contact_name' => ['nullable'], 'contact_email' => ['nullable', 'email'], 'contact_phone' => ['nullable']]));
        $audit->log('provider_created', $provider);
        return response()->json(['data' => $provider], 201);
    }

    public function updateProvider(Request $request, TrainingProvider $provider, AuditLogger $audit): JsonResponse
    {
        $old = $provider->toArray();
        $provider->update($request->only(['name', 'sector', 'city', 'description', 'website', 'status', 'contact_name', 'contact_email', 'contact_phone']));
        $audit->log('provider_updated', $provider, $old, $provider->fresh()->toArray());
        return response()->json(['data' => $provider->fresh()]);
    }

    public function storeUniversity(Request $request, AuditLogger $audit): JsonResponse
    {
        $university = University::create($request->validate(['name' => ['required'], 'city' => ['required'], 'status' => ['nullable']]));
        $audit->log('university_created', $university);
        return response()->json(['data' => $university], 201);
    }

    public function updateUniversity(Request $request, University $university, AuditLogger $audit): JsonResponse
    {
        $old = $university->toArray();
        $university->update($request->only(['name', 'city', 'status']));
        $audit->log('university_updated', $university, $old, $university->fresh()->toArray());
        return response()->json(['data' => $university->fresh()]);
    }

    public function approveOpportunity(Opportunity $opportunity, AuditLogger $audit): JsonResponse
    {
        $old = $opportunity->status;
        $opportunity->update(['status' => 'published']);
        $audit->log('opportunity_approved', $opportunity, ['status' => $old], ['status' => 'published']);
        return response()->json(['data' => $opportunity]);
    }

    public function rejectOpportunity(Opportunity $opportunity, AuditLogger $audit): JsonResponse
    {
        $old = $opportunity->status;
        $opportunity->update(['status' => 'draft']);
        $audit->log('opportunity_rejected', $opportunity, ['status' => $old], ['status' => 'draft']);
        return response()->json(['data' => $opportunity]);
    }

    public function changeApplicationStatus(Request $request, Application $application, AuditLogger $audit): JsonResponse
    {
        $data = $request->validate(['status' => ['required', 'in:submitted,under_review,eligible,shortlisted,interview,accepted,rejected,withdrawn,training_started,completed,evaluated'], 'note' => ['nullable', 'string']]);
        $old = $application->status;
        $application->update(['status' => $data['status'], 'reviewed_by' => $request->user()->id, 'reviewed_at' => now()]);
        ApplicationStatusHistory::create(['application_id' => $application->id, 'from_status' => $old, 'to_status' => $data['status'], 'changed_by' => $request->user()->id, 'note' => $data['note'] ?? null]);
        $audit->log('application_status_changed', $application, ['status' => $old], ['status' => $data['status']]);
        return response()->json(['data' => new ApplicationResource($application->fresh('histories'))]);
    }

    public function noteApplication(Request $request, Application $application, AuditLogger $audit): JsonResponse
    {
        $data = $request->validate(['note' => ['required', 'string', 'max:2000']]);
        ApplicationStatusHistory::create(['application_id' => $application->id, 'from_status' => $application->status, 'to_status' => $application->status, 'changed_by' => $request->user()->id, 'note' => $data['note']]);
        $audit->log('application_note_added', $application);
        return response()->json(['message' => 'تمت إضافة الملاحظة']);
    }

    public function updateSettings(Request $request, AuditLogger $audit): JsonResponse
    {
        foreach ($request->all() as $key => $value) {
            SystemSetting::updateOrCreate(['key' => $key], ['value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value, 'type' => is_bool($value) ? 'boolean' : 'string']);
        }
        $audit->log('settings_updated');
        return $this->settings();
    }
}
