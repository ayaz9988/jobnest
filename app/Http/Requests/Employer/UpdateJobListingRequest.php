<?php

namespace App\Http\Requests\Employer;

use App\Http\Requests\Employer\Concerns\ValidatesJobListing;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateJobListingRequest extends FormRequest
{
    use ValidatesJobListing;

    public function authorize(): bool
    {
        $jobListing = $this->route('jobListing');
        $user = $this->user();

        return $jobListing instanceof JobListing
            && $user instanceof User
            && $user->isEmployer()
            && Gate::forUser($user)->allows(
                'manageJobListing',
                $jobListing,
            );
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->jobListingRules(
            $this->input('intent') === 'publish',
        );
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->jobListingMessages();
    }
}
