<?php

namespace App\Actions\Employers;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class CloseJobListing
{
    public function handle(User $employer, JobListing $jobListing): JobListing
    {
        return DB::transaction(function () use ($employer, $jobListing): JobListing {
            $jobListing = JobListing::query()
                ->whereKey($jobListing->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            Gate::forUser($employer)->authorize('manageJobListing', $jobListing);

            if ($jobListing->status !== JobListing::STATUS_OPEN) {
                throw new JobListingTransitionException(
                    'Cannot close a job listing that is not in open status.',
                );
            }

            $jobListing->update([
                'status' => JobListing::STATUS_CLOSED,
            ]);

            return $jobListing;
        }, 5);
    }
}
