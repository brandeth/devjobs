<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\View\View;

/**
 * A job's details page.
 */
class JobController extends Controller
{
    public function show(JobListing $job): View
    {
        return view('jobs.show', ['job' => $job->load('company')]);
    }
}
