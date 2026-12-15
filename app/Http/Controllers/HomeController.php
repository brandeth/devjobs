<?php

namespace App\Http\Controllers;

use App\Support\SampleJobs;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * The home page: the job listings, filtered by the search bar's query string.
 *
 * There is no Job model yet, so the listings come from SampleJobs. Once jobs live
 * in the database, swap that for a query; the view only needs title, company,
 * location, contract, posted_at and optionally logo, logo_background and url.
 */
class HomeController extends Controller
{
    /** Jobs shown at first, and added by each "Load More". */
    public const PER_PAGE = 12;

    public function __invoke(Request $request): View
    {
        $title = trim((string) $request->query('title'));
        $location = trim((string) $request->query('location'));
        $fullTimeOnly = $request->boolean('full_time');
        $page = max(1, $request->integer('page', 1));

        $matches = SampleJobs::all()
            ->map(fn (array $job) => [...$job, 'url' => route('jobs.show', $job['id'])])
            ->when($title !== '', fn (Collection $jobs) => $jobs->filter(
                fn (array $job) => Str::contains($job['title'], $title, ignoreCase: true)
                    || Str::contains($job['company'], $title, ignoreCase: true),
            ))
            ->when($location !== '', fn (Collection $jobs) => $jobs->filter(
                fn (array $job) => Str::contains($job['location'], $location, ignoreCase: true),
            ))
            ->when($fullTimeOnly, fn (Collection $jobs) => $jobs->where('contract', 'Full Time'))
            ->values();

        // "Load More" keeps the earlier jobs on the page: page 2 shows the first 24, and so on.
        $shown = $page * self::PER_PAGE;

        return view('home', [
            'jobs' => $matches->take($shown),
            'loadMoreUrl' => $matches->count() > $shown
                ? $request->fullUrlWithQuery(['page' => $page + 1])
                : null,
        ]);
    }
}
