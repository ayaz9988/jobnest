<?php

namespace App\Http\Requests\Employer;

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TransitionApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $application = $this->route('application');
        $user = $this->user();

        return $application instanceof Application
            && $user instanceof User
            && $user->isEmployer()
            && Gate::forUser($user)->allows(
                'transitionJobApplication',
                $application,
            );
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'to' => [
                'required',
                'string',
                Rule::in([
                    Application::STATUS_REVIEWED,
                    Application::STATUS_INTERVIEW,
                    Application::STATUS_HIRED,
                    Application::STATUS_REJECTED,
                ]),
            ],
        ];
    }
}
