<?php

namespace App\Enums;

/**
 * A job's contract type, stored in job_listings.contract.
 */
enum Contract: string
{
    case FullTime = 'full_time';
    case PartTime = 'part_time';
    case Freelance = 'freelance';

    /** The text shown on the cards and the job page, e.g. "Full Time". */
    public function label(): string
    {
        return match ($this) {
            self::FullTime => 'Full Time',
            self::PartTime => 'Part Time',
            self::Freelance => 'Freelance',
        };
    }
}
