<?php

namespace App\Http\Controllers\Employer;

use App\Actions\Employers\CloseJobListing;
use App\Actions\Employers\CreateJobListing;
use App\Actions\Employers\JobListingTransitionException;
use App\Actions\Employers\MarkJobListingFilled;
use App\Actions\Employers\PublishJobListing;
use App\Actions\Employers\UpdateJobListing;
use App\Http\Controllers\Controller;
use App\Http\Requests\Employer\StoreJobListingRequest;
use App\Http\Requests\Employer\UpdateJobListingRequest;
use App\Models\Application;
use App\Models\Category;
use App\Models\JobListing;
use App\Models\Skill;
use App\Models\User;
use App\Support\JobListingOptions;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class JobListingController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => [
                'nullable',
                Rule::in(array_keys(JobListingOptions::jobStatuses())),
            ],
        ]);

        $status = $validated['status'] ?? '';
        $employer = $request->user();

        if (! $employer instanceof User) {
            abort(403);
        }

        $listings = $employer->jobListings()
            ->when(
                $status !== '',
                fn ($query) => $query->where('status', $status),
            )
            ->with('category')
            ->withCount([
                'applications',
                'applications as new_applications_count' => fn ($query) => $query->where('status', Application::STATUS_APPLIED),
            ])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('employer.jobs.index', [
            'listings' => $listings,
            'status' => $status,
            'statuses' => JobListingOptions::jobStatuses(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('createJobListing');

        return view('employer.jobs.create', $this->formOptions());
    }

    public function store(
        StoreJobListingRequest $request,
        CreateJobListing $createJobListing,
        PublishJobListing $publishJobListing,
    ): RedirectResponse {
        $employer = $request->user();

        if (! $employer instanceof User) {
            abort(403);
        }

        $jobListing = $createJobListing->handle(
            $employer,
            $request->validated(),
        );

        if ($request->input('intent') === 'publish') {
            try {
                $publishJobListing->handle($employer, $jobListing);
            } catch (JobListingTransitionException $exception) {
                return redirect()
                    ->route('employer.jobs.edit', $jobListing)
                    ->withErrors(['publish' => $exception->getMessage()]);
            }
        }

        return redirect()
            ->route('employer.jobs.edit', $jobListing)
            ->with('status', 'تم حفظ الوظيفة.');
    }

    public function edit(JobListing $jobListing): View
    {
        Gate::authorize('manageJobListing', $jobListing);

        $jobListing->load('skills');

        $selectedSkills = $jobListing->skills
            ->pluck('id')
            ->map(fn (int $id): string => (string) $id)
            ->all();

        $requiredSkills = $jobListing->skills
            ->filter(fn (Skill $skill): bool => (bool) data_get($skill, 'pivot.is_required'))
            ->pluck('id')
            ->map(fn (int $id): string => (string) $id)
            ->all();

        return view('employer.jobs.edit', [
            'jobListing' => $jobListing,
            'selectedSkills' => $selectedSkills,
            'requiredSkills' => $requiredSkills,
            ...$this->formOptions(),
        ]);
    }

    public function update(
        UpdateJobListingRequest $request,
        JobListing $jobListing,
        UpdateJobListing $updateJobListing,
        PublishJobListing $publishJobListing,
    ): RedirectResponse {
        $employer = $request->user();

        if (! $employer instanceof User) {
            abort(403);
        }

        Gate::authorize('manageJobListing', $jobListing);

        $jobListing = $updateJobListing->handle(
            $employer,
            $jobListing,
            $request->validated(),
        );

        if ($request->input('intent') === 'publish') {
            try {
                $publishJobListing->handle($employer, $jobListing);
            } catch (JobListingTransitionException $exception) {
                return redirect()
                    ->route('employer.jobs.edit', $jobListing)
                    ->withErrors(['publish' => $exception->getMessage()]);
            }
        }

        return redirect()
            ->route('employer.jobs.edit', $jobListing)
            ->with('status', 'تم حفظ الوظيفة.');
    }

    public function close(
        Request $request,
        JobListing $jobListing,
        CloseJobListing $closeJobListing,
    ): RedirectResponse {
        $employer = $request->user();

        if (! $employer instanceof User) {
            abort(403);
        }

        Gate::authorize('manageJobListing', $jobListing);

        try {
            $closeJobListing->handle($employer, $jobListing);
        } catch (JobListingTransitionException $exception) {
            return back()->withErrors(['status' => $exception->getMessage()]);
        }

        return back()->with('status', 'تم إغلاق الوظيفة.');
    }

    public function fill(
        Request $request,
        JobListing $jobListing,
        MarkJobListingFilled $markJobListingFilled,
    ): RedirectResponse {
        $employer = $request->user();

        if (! $employer instanceof User) {
            abort(403);
        }

        Gate::authorize('manageJobListing', $jobListing);

        try {
            $markJobListingFilled->handle($employer, $jobListing);
        } catch (JobListingTransitionException $exception) {
            return back()->withErrors(['status' => $exception->getMessage()]);
        }

        return back()->with('status', 'تم تعيين الوظيفة كمكتملة.');
    }

    /**
     * @return array{categories: Collection<int, Category>, skills: Collection<int, Skill>}
     */
    private function formOptions(): array
    {
        return [
            'categories' => Category::query()->orderBy('name')->get(),
            'skills' => Skill::query()->orderBy('name')->get(),
        ];
    }
}
