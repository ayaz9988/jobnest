<?php

namespace App\Http\Controllers\Employer;

use App\Actions\Applications\ApplicationTransitionException;
use App\Actions\Applications\TransitionApplication;
use App\Http\Controllers\Controller;
use App\Http\Requests\Employer\TransitionApplicationRequest;
use App\Models\Application;
use App\Models\JobListing;
use App\Support\JobListingOptions;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ApplicantController extends Controller
{
    public function index(
        Request $request,
        JobListing $jobListing,
        TransitionApplication $transitionApplication,
    ): View {
        Gate::authorize('viewJobApplicants', $jobListing);

        $validated = $request->validate([
            'status' => [
                'nullable',
                Rule::in(array_keys(JobListingOptions::applicationStatuses())),
            ],
        ]);

        $status = $validated['status'] ?? '';

        $applications = $jobListing->applications()
            ->with(['user', 'resume'])
            ->when(
                $status !== '',
                fn ($query) => $query->where('status', $status),
            )
            ->latest('applied_at')
            ->paginate(15)
            ->withQueryString();

        $transitionOptions = $applications->getCollection()
            ->mapWithKeys(function (Application $application) use ($transitionApplication): array {
                $options = collect($transitionApplication->availableTransitions($application))
                    ->map(fn (string $to): array => [
                        'to' => $to,
                        'label' => JobListingOptions::applicationStatus($to),
                        'color' => JobListingOptions::applicationStatusColor($to),
                    ])
                    ->values()
                    ->all();

                return [$application->id => $options];
            });

        return view('employer.jobs.applicants', [
            'jobListing' => $jobListing,
            'applications' => $applications,
            'status' => $status,
            'statusOptions' => JobListingOptions::applicationStatuses(),
            'transitionOptions' => $transitionOptions,
        ]);
    }

    public function transition(
        TransitionApplicationRequest $request,
        Application $application,
        TransitionApplication $transitionApplication,
    ): RedirectResponse {
        Gate::authorize('transitionJobApplication', $application);

        try {
            $transitionApplication->handle(
                $application,
                $request->string('to')->toString(),
            );
        } catch (ApplicationTransitionException $exception) {
            return back()->withErrors([
                'transition' => $exception->getMessage(),
            ]);
        }

        return back()->with('status', 'تم تحديث حالة الطلب.');
    }
}
