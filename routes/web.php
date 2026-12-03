<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Employer\ApplicantController;
use App\Http\Controllers\Employer\ApplicantResumeController;
use App\Http\Controllers\Employer\DashboardController as EmployerDashboardController;
use App\Http\Controllers\Employer\JobListingController;
use App\Http\Controllers\HomeController;
use App\Models\Resume;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', HomeController::class)->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::livewire('profile', 'pages::profile.edit')->name('profile.show');

    Route::livewire('notifications', 'pages::notifications.index')->name('notifications.index');

    Route::livewire('jobs', 'pages::jobs.index')->name('jobs.index');

    Route::livewire('jobs/saved', 'pages::jobs.saved')->name('jobs.saved');

    Route::livewire('jobs/{jobListing}', 'pages::jobs.show')->name('jobs.show');

    Route::livewire('applications', 'pages::applications.index')->name('applications.index');

    Route::livewire('applications/{application}', 'pages::applications.show')->name('applications.show');

    Route::get('resumes/{resume}/download', function (Resume $resume) {
        abort_unless($resume->user_id === Auth::id(), 403);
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
    })->name('resumes.download');
});

Route::middleware(['auth', 'user.role:employer'])
    ->prefix('employer')
    ->name('employer.')
    ->group(function () {
        Route::get('/', EmployerDashboardController::class)->name('dashboard');

        Route::get('jobs', [JobListingController::class, 'index'])->name('jobs.index');
        Route::get('jobs/create', [JobListingController::class, 'create'])->name('jobs.create');
        Route::post('jobs', [JobListingController::class, 'store'])->name('jobs.store');
        Route::get('jobs/{jobListing}/edit', [JobListingController::class, 'edit'])->name('jobs.edit');
        Route::put('jobs/{jobListing}', [JobListingController::class, 'update'])->name('jobs.update');
        Route::patch('jobs/{jobListing}/close', [JobListingController::class, 'close'])->name('jobs.close');
        Route::patch('jobs/{jobListing}/fill', [JobListingController::class, 'fill'])->name('jobs.fill');
        Route::get('jobs/{jobListing}/applicants', [ApplicantController::class, 'index'])->name('jobs.applicants');

        Route::patch('applications/{application}/status', [ApplicantController::class, 'transition'])->name('applications.transition');
        Route::get('applications/{application}/resume', ApplicantResumeController::class)->name('applications.resume');
    });

require __DIR__.'/settings.php';
