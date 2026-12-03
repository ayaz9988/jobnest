<?php

namespace App\Actions\Employers;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class CreateJobListing
{
    public function __construct(
        private readonly SyncJobListingSkills $syncJobListingSkills,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(User $employer, array $data): JobListing
    {
        Gate::forUser($employer)->authorize('createJobListing');

        return DB::transaction(function () use ($employer, $data): JobListing {
            $jobListing = $employer->jobListings()->create([
                'posted_by' => $employer->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'category_id' => $data['category_id'],
                'employment_type' => $data['employment_type'],
                'workplace_type' => $data['workplace_type'],
                'location' => $data['location'] ?? null,
                'salary_min' => $data['salary_min'] ?? null,
                'salary_max' => $data['salary_max'] ?? null,
                'salary_currency' => $data['salary_currency'] ?? null,
                'status' => JobListing::STATUS_DRAFT,
                'expires_at' => $data['expires_at'] ?? null,
                'published_at' => null,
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
