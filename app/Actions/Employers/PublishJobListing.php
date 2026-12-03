<?php

namespace App\Actions\Employers;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PublishJobListing
{
    public function handle(User $employer, JobListing $jobListing): JobListing
    {
        return DB::transaction(function () use ($employer, $jobListing): JobListing {
            $jobListing = JobListing::query()
                ->whereKey($jobListing->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            Gate::forUser($employer)->authorize('manageJobListing', $jobListing);

            if (! in_array($jobListing->status, [
                JobListing::STATUS_DRAFT,
                JobListing::STATUS_CLOSED,
            ], true)) {
                throw new JobListingTransitionException(
                    'Cannot publish a job listing that is not in draft or closed status.',
                );
            }

            if (
                blank($jobListing->title)
                || blank($jobListing->description)
                || blank($jobListing->category_id)
                || blank($jobListing->employment_type)
                || blank($jobListing->workplace_type)
            ) {
                throw new JobListingTransitionException(
                    'Please complete the essential job details before publishing.',
                );
            }

            if ($jobListing->expires_at?->isPast()) {
                throw new JobListingTransitionException(
                    'The job listing expiration date must be in the future.',
                );
            }

            $attributes = [
                'status' => JobListing::STATUS_OPEN,
            ];

            if ($jobListing->published_at === null) {
                $attributes['published_at'] = now();
            }

            $jobListing->update($attributes);

            return $jobListing;
        }, 5);
    }
}
