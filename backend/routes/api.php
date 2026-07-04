<?php

use App\Http\Controllers\Api\Admin\AdminController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\CertificateVerificationController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\Partner\PartnerController;
use App\Http\Controllers\Api\Provider\ProviderController;
use App\Http\Controllers\Api\Student\StudentController;
use App\Http\Controllers\Api\University\UniversityController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->middleware('throttle:auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
});

Route::get('certificates/verify/{verificationCode}', [CertificateVerificationController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    Route::get('conversations', [MessageController::class, 'index']);
    Route::post('conversations', [MessageController::class, 'store']);
    Route::get('conversations/{conversation}', [MessageController::class, 'show']);
    Route::post('conversations/{conversation}/messages', [MessageController::class, 'send']);

    Route::prefix('student')->middleware('role:student')->group(function () {
        Route::get('dashboard', [StudentController::class, 'dashboard']);
        Route::get('profile', [StudentController::class, 'profile']);
        Route::put('profile', [StudentController::class, 'updateProfile']);
        Route::post('profile/skills', [StudentController::class, 'addSkill']);
        Route::delete('profile/skills/{skill}', [StudentController::class, 'removeSkill']);
        Route::post('files', [StudentController::class, 'uploadFile']);
        Route::get('opportunities', [StudentController::class, 'opportunities']);
        Route::get('opportunities/{opportunity}', [StudentController::class, 'opportunity']);
        Route::post('opportunities/{opportunity}/bookmark', [StudentController::class, 'bookmark']);
        Route::delete('opportunities/{opportunity}/bookmark', [StudentController::class, 'unbookmark']);
        Route::post('opportunities/{opportunity}/apply', [StudentController::class, 'apply']);
        Route::get('applications', [StudentController::class, 'applications']);
        Route::get('applications/{application}', [StudentController::class, 'application']);
        Route::post('applications/{application}/withdraw', [StudentController::class, 'withdraw']);
        Route::get('readiness', [StudentController::class, 'readiness']);
        Route::post('workshops/{workshop}/register', [StudentController::class, 'registerWorkshop']);
        Route::get('certificates', [StudentController::class, 'certificates']);
        Route::get('certificates/{certificate}', [StudentController::class, 'certificate']);
        Route::post('evaluations/{internship}', [StudentController::class, 'evaluate']);
    });

    Route::prefix('provider')->middleware('role:provider_admin')->group(function () {
        Route::get('dashboard', [ProviderController::class, 'dashboard']);
        Route::get('opportunities', [ProviderController::class, 'opportunities']);
        Route::post('opportunities', [ProviderController::class, 'storeOpportunity']);
        Route::get('opportunities/{opportunity}', [ProviderController::class, 'showOpportunity']);
        Route::put('opportunities/{opportunity}', [ProviderController::class, 'updateOpportunity']);
        Route::get('opportunities/{opportunity}/candidates', [ProviderController::class, 'candidates']);
        Route::post('applications/{application}/accept', [ProviderController::class, 'accept']);
        Route::post('applications/{application}/reject', [ProviderController::class, 'reject']);
        Route::post('applications/{application}/schedule-interview', [ProviderController::class, 'scheduleInterview']);
        Route::post('internships/{internship}/evaluate', [ProviderController::class, 'evaluateInternship']);
    });

    Route::prefix('university')->middleware('role:university_coordinator')->group(function () {
        Route::get('dashboard', [UniversityController::class, 'dashboard']);
        Route::get('students', [UniversityController::class, 'students']);
        Route::get('reports', [UniversityController::class, 'reports']);
        Route::get('reports/export-pdf', [UniversityController::class, 'exportPdf']);
        Route::get('reports/export-excel', [UniversityController::class, 'exportExcel']);
    });

    Route::prefix('partner')->middleware('role:partner')->group(function () {
        Route::get('impact', [PartnerController::class, 'impact']);
        Route::get('impact/export-pdf', [PartnerController::class, 'exportPdf']);
    });

    Route::prefix('admin')->middleware('role:admin,support')->group(function () {
        Route::get('dashboard', [AdminController::class, 'dashboard']);
        Route::get('users', [AdminController::class, 'users']);
        Route::post('users', [AdminController::class, 'storeUser']);
        Route::put('users/{user}', [AdminController::class, 'updateUser']);
        Route::get('students', [AdminController::class, 'students']);
        Route::get('providers', [AdminController::class, 'providers']);
        Route::post('providers', [AdminController::class, 'storeProvider']);
        Route::put('providers/{provider}', [AdminController::class, 'updateProvider']);
        Route::get('universities', [AdminController::class, 'universities']);
        Route::post('universities', [AdminController::class, 'storeUniversity']);
        Route::put('universities/{university}', [AdminController::class, 'updateUniversity']);
        Route::get('opportunities', [AdminController::class, 'opportunities']);
        Route::post('opportunities/{opportunity}/approve', [AdminController::class, 'approveOpportunity']);
        Route::post('opportunities/{opportunity}/reject', [AdminController::class, 'rejectOpportunity']);
        Route::get('applications', [AdminController::class, 'applications']);
        Route::get('applications/{application}', [AdminController::class, 'application']);
        Route::post('applications/{application}/change-status', [AdminController::class, 'changeApplicationStatus']);
        Route::post('applications/{application}/note', [AdminController::class, 'noteApplication']);
        Route::get('reports', [AdminController::class, 'reports']);
        Route::get('audit-logs', [AdminController::class, 'auditLogs']);
        Route::get('settings', [AdminController::class, 'settings']);
        Route::put('settings', [AdminController::class, 'updateSettings']);
    });
});
