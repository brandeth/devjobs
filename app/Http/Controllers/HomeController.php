<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * The home page: the job listings, filtered by the search bar's query string.
 *
 * There is no Job model yet, so the listings come from sampleJobs(). Once jobs live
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

        $matches = $this->sampleJobs()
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

    /**
     * Placeholder listings with the companies and brand colors from the design.
     *
     * @return Collection<int, array{title: string, company: string, location: string, contract: string, posted_at: Carbon, logo_background: string}>
     */
    private function sampleJobs(): Collection
    {
        return collect([
            ['Senior Software Engineer', 'Scoot', 'United Kingdom', 'Full Time', now()->subHours(5), '#E99210'],
            ['Haskell and PureScript Dev', 'Blogr', 'United States', 'Part Time', now()->subHours(20), '#E54D25'],
            ['Midlevel Back End Engineer', 'Vector', 'Russia', 'Part Time', now()->subDay(), '#34353F'],
            ['Senior Application Engineer', 'Office Lite', 'Japan', 'Full Time', now()->subDays(3), '#2F4FC7'],
            ['Remote DevOps Engineer', 'Pod', 'Thailand', 'Part Time', now()->subDays(5), '#132034'],
            ['Desktop Support Manager', 'Creative', 'Germany', 'Part Time', now()->subWeek(), '#4E1853'],
            ['iOS Engineer', 'Pomodoro', 'United States', 'Full Time', now()->subWeek(), '#4722C6'],
            ['Senior EJB Developer', 'Maker', 'United Kingdom', 'Part Time', now()->subWeek(), '#21427D'],
            ['Senior Frontend Developer', 'Coffeeroasters', 'New Zealand', 'Full Time', now()->subWeeks(2), '#F2DECB'],
            ['App & Website Designer', 'Mastercraft', 'United States', 'Part Time', now()->subWeeks(2), '#1F1F1F'],
            ['Software Engineer', 'Crowdfund', 'Russia', 'Full Time', now()->subWeeks(2), '#37C790'],
            ['Database Administrator', 'Typemaster', 'United Kingdom', 'Part Time', now()->subWeeks(3), '#F16718'],
            ['Senior Frontend Engineer', 'Scoot', 'Germany', 'Full Time', now()->subWeeks(3), '#E99210'],
            ['Full Stack Laravel Developer', 'Vector', 'Philippines', 'Full Time', now()->subMonth(), '#34353F'],
            ['Junior Data Analyst', 'Pod', 'Canada', 'Part Time', now()->subMonth(), '#132034'],
        ])->map(fn (array $job) => array_combine(
            ['title', 'company', 'location', 'contract', 'posted_at', 'logo_background'],
            $job,
        ));
    }
}
