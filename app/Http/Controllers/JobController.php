<?php

namespace App\Http\Controllers;

use App\Support\SampleJobs;
use Illuminate\View\View;

/**
 * A job's details page. Jobs come from SampleJobs until there is a Job model.
 */
class JobController extends Controller
{
    public function show(int $id): View
    {
        $job = SampleJobs::find($id) ?? abort(404);

        return view('jobs.show', ['job' => $job]);
    }
}
