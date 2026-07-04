<?php

namespace App\Services;

use App\Models\Certificate;
use Illuminate\Support\Str;

class CertificateService
{
    public function makeVerificationCode(): string
    {
        do {
            $code = 'JOU-'.now()->format('Y').'-'.Str::upper(Str::random(8));
        } while (Certificate::where('verification_code', $code)->exists());

        return $code;
    }
}
