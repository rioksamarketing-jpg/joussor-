<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;

class CertificateVerificationController extends Controller
{
    public function show(string $verificationCode): JsonResponse
    {
        $certificate = Certificate::with('studentProfile.user', 'internship.opportunity.provider')
            ->where('verification_code', $verificationCode)
            ->firstOrFail();

        return response()->json(['data' => $certificate]);
    }
}
