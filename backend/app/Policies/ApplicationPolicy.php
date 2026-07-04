<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\TrainingProvider;
use App\Models\User;

class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        return in_array($user->role, ['admin', 'super_admin', 'support'], true)
            || ($user->role === 'student' && $application->studentProfile?->user_id === $user->id)
            || ($user->role === 'provider_admin' && TrainingProvider::where('contact_email', $user->email)->whereKey($application->opportunity?->training_provider_id)->exists());
    }

    public function update(User $user, Application $application): bool
    {
        return in_array($user->role, ['admin', 'super_admin'], true)
            || ($user->role === 'provider_admin' && TrainingProvider::where('contact_email', $user->email)->whereKey($application->opportunity?->training_provider_id)->exists());
    }
}
