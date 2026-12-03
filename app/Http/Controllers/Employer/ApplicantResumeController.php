<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicantResumeController extends Controller
{
    public function __invoke(
        Request $request,
        Application $application,
    ): StreamedResponse {
        $user = $request->user();

        if (! $user instanceof User || ! $user->isEmployer()) {
            abort(403);
        }

        $application->loadMissing(['jobListing', 'resume']);

        $jobListing = $application->jobListing;

        abort_if($jobListing === null, 404);

        Gate::forUser($user)->authorize('viewJobApplicants', $jobListing);

        $resume = $application->resume;

        abort_if($resume === null, 404);
        abort_unless($resume->user_id === $application->user_id, 404);
        abort_unless($resume->hasStoredFile(), 404);

        $disk = Storage::disk('local');

        return response()->streamDownload(function () use ($disk, $resume): void {
            $stream = $disk->readStream($resume->file_path);

            if (is_resource($stream)) {
                fpassthru($stream);
                fclose($stream);
            }
        }, $resume->downloadName(), [
            'Content-Type' => $resume->mime_type ?: 'application/octet-stream',
        ]);
    }
}
