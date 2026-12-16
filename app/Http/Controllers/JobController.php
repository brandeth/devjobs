<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * A job's details page. A demo account's job is only shown to that account; anyone
 * else gets a 404, as if it didn't exist.
 */
class JobController extends Controller
{
    public function show(Request $request, JobListing $job): View
    {
        $job->load('company.user');

        abort_unless($job->isVisibleTo($request->user()), 404);

        return view('jobs.show', ['job' => $job]);
    }
}
