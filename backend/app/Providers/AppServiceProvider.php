<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\Opportunity;
use App\Models\StudentProfile;
use App\Policies\ApplicationPolicy;
use App\Policies\OpportunityPolicy;
use App\Policies\StudentProfilePolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('auth', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
        Gate::policy(StudentProfile::class, StudentProfilePolicy::class);
        Gate::policy(Opportunity::class, OpportunityPolicy::class);
        Gate::policy(Application::class, ApplicationPolicy::class);
    }
}
