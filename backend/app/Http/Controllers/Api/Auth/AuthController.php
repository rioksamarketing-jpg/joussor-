<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request, AuditLogger $audit): JsonResponse
    {
        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password) || $user->status !== 'active') {
            return response()->json(['message' => 'بيانات الدخول غير صحيحة'], 422);
        }

        if ($request->filled('role') && $request->role !== $user->role && $user->role !== 'super_admin') {
            return response()->json(['message' => 'نوع الحساب لا يطابق بيانات المستخدم'], 422);
        }

        $user->forceFill(['last_login_at' => now()])->save();
        $token = $user->createToken('frontend')->plainTextToken;
        $audit->log('user_login', $user);

        return response()->json([
            'token' => $token,
            'user' => new UserResource($user),
            'redirect_to' => match ($user->role) {
                'student' => '/student/dashboard',
                'provider_admin' => '/provider/dashboard',
                'university_coordinator' => '/university/dashboard',
                'partner' => '/partner/impact',
                default => '/admin/dashboard',
            },
        ]);
    }

    public function me(): UserResource
    {
        return new UserResource(request()->user()->load('studentProfile'));
    }

    public function logout(AuditLogger $audit): JsonResponse
    {
        $audit->log('user_logout', request()->user());
        request()->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'تم تسجيل الخروج']);
    }
}
