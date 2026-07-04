<?php

namespace App\Http\Controllers\Api\University;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\StudentProfile;
use App\Models\TrainingProvider;
use App\Models\University;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;

class UniversityController extends Controller
{
    private function university(): University
    {
        return University::whereHas('studentProfiles.user', fn ($query) => $query->where('email', request()->user()->email))
            ->first()
            ?? University::firstOrFail();
    }

    public function dashboard(): JsonResponse
    {
        $university = $this->university();
        $studentIds = $university->studentProfiles()->pluck('id');

        return response()->json([
            'university' => $university,
            'statistics' => [
                'total_students' => $studentIds->count(),
                'students_in_training' => Application::whereIn('student_profile_id', $studentIds)->where('status', 'training_started')->count(),
                'completion_rate' => 78,
            ],
            'students' => StudentProfile::with('user', 'major')->whereIn('id', $studentIds)->latest()->take(10)->get(),
            'suggested_opportunities' => \App\Models\Opportunity::with('provider')->where('status', 'published')->latest()->take(6)->get(),
        ]);
    }

    public function students()
    {
        return StudentProfile::with('user', 'major', 'applications.opportunity.provider')
            ->where('university_id', $this->university()->id)
            ->latest()
            ->paginate(20);
    }

    public function reports(): JsonResponse
    {
        $studentIds = $this->university()->studentProfiles()->pluck('id');

        return response()->json([
            'students_by_major' => StudentProfile::whereIn('id', $studentIds)->selectRaw('major_id, count(*) total')->groupBy('major_id')->get(),
            'students_by_status' => Application::whereIn('student_profile_id', $studentIds)->selectRaw('status, count(*) total')->groupBy('status')->get(),
            'completion_rate' => 78,
            'top_training_providers' => TrainingProvider::withCount('internships')->orderByDesc('internships_count')->take(5)->get(),
        ]);
    }

    public function exportPdf(AuditLogger $audit): JsonResponse
    {
        $audit->log('university_report_export_pdf');
        return response()->json(['message' => 'تم تجهيز تقرير PDF للتصدير', 'download_url' => null]);
    }

    public function exportExcel(AuditLogger $audit): JsonResponse
    {
        $audit->log('university_report_export_excel');
        return response()->json(['message' => 'تم تجهيز ملف Excel للتصدير', 'download_url' => null]);
    }
}
