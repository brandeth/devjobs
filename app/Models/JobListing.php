<?php

namespace App\Models;

use App\Enums\Contract;
use Carbon\CarbonImmutable;
use Database\Factories\JobListingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A job opening. (Not "Job": Laravel's queue already uses the jobs table.)
 *
 * @property int $id
 * @property int $company_id
 * @property string $title
 * @property string $location
 * @property Contract $contract
 * @property CarbonImmutable $posted_at
 * @property string $apply_url
 * @property string $description
 * @property array{content: string, items: list<string>} $requirements
 * @property array{content: string, items: list<string>} $role
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Company $company
 */
#[Fillable(['title', 'location', 'contract', 'posted_at', 'apply_url', 'description', 'requirements', 'role'])]
class JobListing extends Model
{
    /** @use HasFactory<JobListingFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'contract' => Contract::class,
            'posted_at' => 'datetime',
            'requirements' => 'array',
            'role' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Company, $this>
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Narrow the listings to the search bar's filters. Blank filters are ignored, and
     * matching ignores case (ILIKE on Postgres).
     *
     * @param  Builder<self>  $query
     */
    public function scopeSearch(Builder $query, ?string $title = null, ?string $location = null, bool $fullTimeOnly = false): void
    {
        $title = trim((string) $title);
        $location = trim((string) $location);

        $query
            // The title filter also matches the company name ("title, companies, expertise").
            ->when($title !== '', fn (Builder $query) => $query->where(
                fn (Builder $query) => $query
                    ->whereLike('title', "%{$title}%")
                    ->orWhereHas('company', fn (Builder $company) => $company->whereLike('name', "%{$title}%")),
            ))
            ->when($location !== '', fn (Builder $query) => $query->whereLike('location', "%{$location}%"))
            ->when($fullTimeOnly, fn (Builder $query) => $query->where('contract', Contract::FullTime));
    }

    /**
     * Only the jobs this viewer may see: every job except those posted by demo accounts,
     * which only their own account sees (see config/demo.php).
     *
     * @param  Builder<self>  $query
     */
    public function scopeVisibleTo(Builder $query, ?User $viewer): void
    {
        $query->whereHas('company', fn (Builder $company) => $company->where(
            fn (Builder $company) => $company
                ->whereNull('user_id')
                ->orWhereHas('user', fn (Builder $user) => $user->whereNull('demo_expires_at'))
                ->when($viewer, fn (Builder $company) => $company->orWhere('user_id', $viewer?->id)),
        ));
    }

    /** Posted by a demo account, so only that account can see it. */
    public function isPrivate(): bool
    {
        return (bool) $this->company->user?->isDemo();
    }

    public function isVisibleTo(?User $viewer): bool
    {
        return ! $this->isPrivate() || $this->company->user_id === $viewer?->id;
    }
}
