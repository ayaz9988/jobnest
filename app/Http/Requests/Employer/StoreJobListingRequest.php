<?php

namespace App\Http\Requests\Employer;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreJobListingRequest extends FormRequest
{
    use Concerns\ValidatesJobListing;

    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && $user->isEmployer();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->jobListingRules($this->input('intent') === 'publish');
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->jobListingMessages();
    }
}
