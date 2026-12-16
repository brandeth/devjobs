<?php

namespace App\Policies;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Employers manage only their own company's jobs. Who can view a job is up to
 * JobListing::isVisibleTo() (demo accounts' jobs are private).
 */
class JobListingPolicy
{
    /** Posting needs a company to post for, and demo accounts have a job limit. */
    public function create(User $user): Response
    {
        $company = $user->company;

        if (! $company) {
            return Response::deny(__('Set up your company before posting a job.'));
        }

        $limit = config()->integer('demo.max_jobs');

        if ($user->isDemo() && $company->jobListings()->count() >= $limit) {
            return Response::deny(__('Demo accounts can have up to :count jobs. Delete one to post another.', ['count' => $limit]));
        }

        return Response::allow();
    }

    public function update(User $user, JobListing $job): bool
    {
        return $this->owns($user, $job);
    }

    public function delete(User $user, JobListing $job): bool
    {
        return $this->owns($user, $job);
    }

    private function owns(User $user, JobListing $job): bool
    {
        return $job->company->user_id === $user->id;
    }
}
