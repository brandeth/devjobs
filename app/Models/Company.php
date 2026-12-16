<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\CompanyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $name
 * @property string $website
 * @property string|null $logo Uploaded file on the public disk, or a URL / absolute path.
 * @property string|null $logo_background
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read string $website_label
 * @property-read string|null $logo_url
 * @property-read User|null $user
 */
#[Fillable(['name', 'website', 'logo', 'logo_background'])]
class Company extends Model
{
    /** @use HasFactory<CompanyFactory> */
    use HasFactory;

    /** Where uploaded logos are stored, on the public disk. */
    public const LOGO_DIRECTORY = 'logos';

    /**
     * The user who manages the company and posts its jobs. The sample companies have none.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<JobListing, $this>
     */
    public function jobListings(): HasMany
    {
        return $this->hasMany(JobListing::class);
    }

    /** The website without its scheme, as shown on the job page ("example.com/scoot"). */
    public function getWebsiteLabelAttribute(): string
    {
        return Str::after($this->website, '://');
    }

    /** The logo's URL for an <img>, or null when the company has no logo. */
    public function getLogoUrlAttribute(): ?string
    {
        if (blank($this->logo)) {
            return null;
        }

        if (Str::startsWith($this->logo, ['http://', 'https://', '/'])) {
            return $this->logo;
        }

        return Storage::disk('public')->url($this->logo);
    }
}
