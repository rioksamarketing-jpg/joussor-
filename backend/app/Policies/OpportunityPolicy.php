<?php

namespace App\Policies;

use App\Models\Opportunity;
use App\Models\TrainingProvider;
use App\Models\User;

class OpportunityPolicy
{
    public function view(User $user, Opportunity $opportunity): bool
    {
        return $opportunity->status === 'published' || in_array($user->role, ['admin', 'super_admin'], true) || $this->providerOwns($user, $opportunity);
    }

    public function update(User $user, Opportunity $opportunity): bool
    {
        return in_array($user->role, ['admin', 'super_admin'], true) || $this->providerOwns($user, $opportunity);
    }

    private function providerOwns(User $user, Opportunity $opportunity): bool
    {
        if ($user->role !== 'provider_admin') {
            return false;
        }

        return TrainingProvider::where('contact_email', $user->email)->whereKey($opportunity->training_provider_id)->exists();
    }
}
