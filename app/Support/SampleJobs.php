<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Placeholder job listings, with the companies and brand colors from the designs.
 *
 * There is no Job model yet. Once jobs live in the database, replace the callers'
 * use of this class with queries; the views read the same keys.
 *
 * Company sites and apply links point at example.com, so they never send anyone
 * to a real company's website.
 *
 * @phpstan-type SampleJob array{
 *     id: int,
 *     title: string,
 *     company: string,
 *     location: string,
 *     contract: string,
 *     posted_at: CarbonImmutable,
 *     logo_background: string,
 *     website: string,
 *     apply_url: string,
 *     description: string,
 *     requirements: array{content: string, items: list<string>},
 *     role: array{content: string, items: list<string>},
 * }
 */
final class SampleJobs
{
    /**
     * Every job, newest first. The id is the job's position in this list, starting at 1.
     *
     * @return Collection<int, SampleJob>
     */
    public static function all(): Collection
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
        ])->map(fn (array $row, int $index): array => self::job($index + 1, ...$row));
    }

    /**
     * @return SampleJob|null
     */
    public static function find(int $id): ?array
    {
        return self::all()->firstWhere('id', $id);
    }

    /**
     * @return SampleJob
     */
    private static function job(int $id, string $title, string $company, string $location, string $contract, CarbonImmutable $postedAt, string $logoBackground): array
    {
        $website = 'https://example.com/'.str($company)->slug();

        return [
            'id' => $id,
            'title' => $title,
            'company' => $company,
            'location' => $location,
            'contract' => $contract,
            'posted_at' => $postedAt,
            'logo_background' => $logoBackground,
            'website' => $website,
            'apply_url' => $website.'/apply',
            'description' => "{$company} is looking for a {$title} to join its team. ".self::DESCRIPTION,
            'requirements' => self::REQUIREMENTS,
            'role' => self::ROLE,
        ];
    }

    // Filler copy, as in the design, shared by every job.

    private const DESCRIPTION = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed hendrerit sem in mattis mattis. '
        .'Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. '
        .'Integer vitae libero ac risus egestas placerat. Vestibulum commodo felis quis tortor. '
        .'Ut aliquam sollicitudin leo. Cras iaculis ultricies nulla. Donec quis dui at dolor tempor interdum. '
        .'Vivamus molestie gravida turpis. Fusce lobortis lorem at ipsum semper sagittis. Nam convallis pellentesque nisl.';

    private const REQUIREMENTS = [
        'content' => 'Morbi interdum mollis sapien. Sed ac risus. Phasellus lacinia, magna a ullamcorper laoreet, '
            .'lectus arcu pulvinar risus, vitae facilisis libero dolor a purus. Sed vel lacus. Mauris nibh felis, '
            .'adipiscing varius, adipiscing in, lacinia vel, tellus. Suspendisse ac urna. Etiam pellentesque mauris ut lectus.',
        'items' => [
            'Morbi interdum mollis sapien. Sed',
            'Phasellus lacinia magna a ullamcorper laoreet, lectus arcu.',
            'Mauris nibh felis, adipiscing varius, adipiscing in, lacinia vel, tellus. Suspendisse ac urna. Etiam pellentesque mauris ut lectus.',
            'Morbi interdum mollis sapien. Sed',
        ],
    ];

    private const ROLE = [
        'content' => 'Sed egestas, ante et vulputate volutpat, eros pede semper est, vitae luctus metus libero eu augue. '
            .'Morbi purus libero, faucibus adipiscing, commodo quis, gravida id, est. Sed lectus. Praesent elementum '
            .'hendrerit tortor. Sed semper lorem at felis. Vestibulum volutpat, lacus a ultrices sagittis.',
        'items' => [
            'Morbi interdum mollis sapien. Sed',
            'Phasellus lacinia magna a ullamcorper laoreet, lectus arcu.',
            'Mauris nibh felis, adipiscing varius, adipiscing in, lacinia vel, tellus. Suspendisse ac urna. Etiam pellentesque mauris ut lectus.',
            'Morbi interdum mollis sapien. Sed',
        ],
    ];
}
