<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $employer = $request->user();

        if (! $employer instanceof User || ! $employer->isEmployer()) {
            abort(403);
        }

        $listingIds = $employer->jobListings()->pluck('id');

        $stats = [
            'active_listings' => $employer->jobListings()->open()->count(),
            'total_applications' => Application::query()
                ->whereIn('job_listing_id', $listingIds)
                ->count(),
            'new_applications' => Application::query()
                ->whereIn('job_listing_id', $listingIds)
                ->where('status', Application::STATUS_APPLIED)
                ->count(),
            'interviews' => Application::query()
                ->whereIn('job_listing_id', $listingIds)
                ->where('status', Application::STATUS_INTERVIEW)
                ->count(),
        ];

        $recentApplications = Application::query()
            ->whereIn('job_listing_id', $listingIds)
            ->with(['user', 'jobListing'])
            ->latest('applied_at')
            ->take(5)
            ->get();

        return view('employer.dashboard', compact('stats', 'recentApplications'));
    }
}
