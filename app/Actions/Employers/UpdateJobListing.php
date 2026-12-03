<?php

namespace App\Actions\Employers;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class UpdateJobListing
{
    public function __construct(
        private readonly SyncJobListingSkills $syncJobListingSkills,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(User $employer, JobListing $jobListing, array $data): JobListing
    {
        return DB::transaction(function () use ($employer, $jobListing, $data): JobListing {
            $jobListing = JobListing::query()
                ->whereKey($jobListing->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            Gate::forUser($employer)->authorize('manageJobListing', $jobListing);

            $jobListing->update([
                'title' => $data['title'],
                'description' => $data['description'],
                'category_id' => $data['category_id'],
                'employment_type' => $data['employment_type'],
                'workplace_type' => $data['workplace_type'],
                'location' => $data['location'] ?? null,
                'salary_min' => $data['salary_min'] ?? null,
                'salary_max' => $data['salary_max'] ?? null,
                'salary_currency' => $data['salary_currency'] ?? null,
                'expires_at' => $data['expires_at'] ?? null,
            ]);

            $this->syncJobListingSkills->handle(
                $jobListing,
                $data['selected_skills'] ?? [],
                $data['required_skills'] ?? [],
            );

            return $jobListing;
        }, 5);
    }
}
