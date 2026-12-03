<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class EmployerServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('createJobListing', function (User $user): bool {
            return $user->isEmployer();
        });

        Gate::define('manageJobListing', function (User $user, JobListing $listing): bool {
            return $user->isEmployer()
                && (int) $listing->posted_by === (int) $user->getKey();
        });

        Gate::define('viewJobApplicants', function (User $user, JobListing $listing): bool {
            return $user->isEmployer()
                && (int) $listing->posted_by === (int) $user->getKey();
        });

        Gate::define('transitionJobApplication', function (User $user, Application $application): bool {
            return $user->isEmployer()
                && (int) $application->jobListing?->posted_by === (int) $user->getKey();
        });
    }
}
