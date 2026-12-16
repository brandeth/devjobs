<?php

namespace App\Policies;

use App\Models\JobListing;
use App\Models\User;

/**
 * Employers manage only their own company's jobs. Anyone can view a job.
 */
class JobListingPolicy
{
    /** Posting needs a company to post for. */
    public function create(User $user): bool
    {
        return $user->company()->exists();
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
