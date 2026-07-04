<?php

namespace App\Policies;

use App\Models\StudentProfile;
use App\Models\User;

class StudentProfilePolicy
{
    public function view(User $user, StudentProfile $profile): bool
    {
        return in_array($user->role, ['admin', 'super_admin'], true)
            || ($user->role === 'student' && $profile->user_id === $user->id)
            || ($user->role === 'university_coordinator' && $profile->university_id !== null);
    }

    public function update(User $user, StudentProfile $profile): bool
    {
        return $user->role === 'super_admin' || ($user->role === 'student' && $profile->user_id === $user->id);
    }
}
