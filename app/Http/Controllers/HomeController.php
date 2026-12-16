<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The home page: the newest job listings, filtered by the search bar's query string.
 */
class HomeController extends Controller
{
    /** Jobs shown at first, and added by each "Load More". */
    public const PER_PAGE = 12;

    public function __invoke(Request $request): View
    {
        $page = max(1, $request->integer('page', 1));

        // "Load More" keeps the earlier jobs on the page: page 2 shows the first 24, and so on.
        $shown = $page * self::PER_PAGE;

        // One extra row tells whether there is anything left to load, without a count query.
        $jobs = JobListing::query()
            ->with('company')
            ->search(
                title: $request->string('title')->toString(),
                location: $request->string('location')->toString(),
                fullTimeOnly: $request->boolean('full_time'),
            )
            ->latest('posted_at')
            ->orderByDesc('id')
            ->limit($shown + 1)
            ->get();

        return view('home', [
            // The cards take plain values, so the view doesn't depend on the models.
            'jobs' => $jobs->take($shown)->map(fn (JobListing $job) => [
                'title' => $job->title,
                'company' => $job->company->name,
                'location' => $job->location,
                'contract' => $job->contract->label(),
                'posted_at' => $job->posted_at,
                'logo' => $job->company->logo,
                'logo_background' => $job->company->logo_background,
                'url' => route('jobs.show', $job),
            ]),
            'loadMoreUrl' => $jobs->count() > $shown
                ? $request->fullUrlWithQuery(['page' => $page + 1])
                : null,
        ]);
    }
}
