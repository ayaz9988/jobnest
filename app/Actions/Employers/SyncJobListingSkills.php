<?php

namespace App\Actions\Employers;

use App\Models\JobListing;

class SyncJobListingSkills
{
    /**
     * @param  array<int, int|string>  $selectedSkills
     * @param  array<int, int|string>  $requiredSkills
     */
    public function handle(
        JobListing $jobListing,
        array $selectedSkills,
        array $requiredSkills,
    ): void {
        $selected = collect($selectedSkills)
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->values();

        $required = collect($requiredSkills)
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->values();

        $jobListing->skills()->sync(
            $selected->mapWithKeys(fn (int $id): array => [
                $id => [
                    'is_required' => $required->contains($id),
                ],
            ])->all(),
        );
    }
}
