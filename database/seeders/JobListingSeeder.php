<?php

namespace Database\Seeders;

use App\Enums\Contract;
use App\Models\Company;
use App\Models\JobListing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * The companies, brand colors, logos and jobs from the designs, with the designs' filler copy.
 * Company sites and apply links point at example.com, never a real company's site.
 * Logos are in public/images/logos, one SVG per company: its name in lowercase, without spaces.
 *
 * Safe to run again, e.g. on every deploy: it updates the companies and jobs it
 * created before (matched by website and title), so their IDs and links stay the
 * same and "posted" times are fresh. Companies owned by an account are never touched.
 *
 *     php artisan db:seed --class=JobListingSeeder
 */
class JobListingSeeder extends Seeder
{
    /** Where the companies' logos are, under public/. */
    public const LOGO_PATH = '/images/logos';

    /** Company name => brand color. */
    private const COMPANIES = [
        'Scoot' => '#E99210',
        'Blogr' => '#E54D25',
        'Vector' => '#34353F',
        'Office Lite' => '#2F4FC7',
        'Pod' => '#132034',
        'Creative' => '#4E1853',
        'Pomodoro' => '#4722C6',
        'Maker' => '#21427D',
        'Coffeeroasters' => '#F2DECB',
        'Mastercraft' => '#1F1F1F',
        'Crowdfund' => '#37C790',
        'Typemaster' => '#F16718',
    ];

    /** The public path of a company's logo, e.g. "Office Lite" => /images/logos/officelite.svg. */
    public static function logoFor(string $company): string
    {
        return self::LOGO_PATH.'/'.Str::lower(str_replace(' ', '', $company)).'.svg';
    }

    public function run(): void
    {
        $companies = collect(self::COMPANIES)->map(function (string $color, string $name) {
            $website = 'https://example.com/'.Str::slug($name);

            return Company::query()->updateOrCreate(
                ['website' => $website, 'user_id' => null],
                ['name' => $name, 'logo' => self::logoFor($name), 'logo_background' => $color],
            );
        });

        $jobs = [
            ['Senior Software Engineer', 'Scoot', 'United Kingdom', Contract::FullTime, now()->subHours(5)],
            ['Haskell and PureScript Dev', 'Blogr', 'United States', Contract::PartTime, now()->subHours(20)],
            ['Midlevel Back End Engineer', 'Vector', 'Russia', Contract::PartTime, now()->subDay()],
            ['Senior Application Engineer', 'Office Lite', 'Japan', Contract::FullTime, now()->subDays(3)],
            ['Remote DevOps Engineer', 'Pod', 'Thailand', Contract::PartTime, now()->subDays(5)],
            ['Desktop Support Manager', 'Creative', 'Germany', Contract::PartTime, now()->subWeek()],
            ['iOS Engineer', 'Pomodoro', 'United States', Contract::FullTime, now()->subWeek()->subMinute()],
            ['Senior EJB Developer', 'Maker', 'United Kingdom', Contract::PartTime, now()->subWeek()->subMinutes(2)],
            ['Senior Frontend Developer', 'Coffeeroasters', 'New Zealand', Contract::FullTime, now()->subWeeks(2)],
            ['App & Website Designer', 'Mastercraft', 'United States', Contract::PartTime, now()->subWeeks(2)->subMinute()],
            ['Software Engineer', 'Crowdfund', 'Russia', Contract::FullTime, now()->subWeeks(2)->subMinutes(2)],
            ['Database Administrator', 'Typemaster', 'United Kingdom', Contract::PartTime, now()->subWeeks(3)],
            ['Senior Frontend Engineer', 'Scoot', 'Germany', Contract::FullTime, now()->subWeeks(3)->subMinute()],
            ['Full Stack Laravel Developer', 'Vector', 'Philippines', Contract::FullTime, now()->subMonth()],
            ['Junior Data Analyst', 'Pod', 'Canada', Contract::PartTime, now()->subMonth()->subMinute()],
        ];

        foreach ($jobs as [$title, $companyName, $location, $contract, $postedAt]) {
            $company = $companies[$companyName];

            $company->jobListings()->updateOrCreate(['title' => $title], [
                'location' => $location,
                'contract' => $contract,
                'posted_at' => $postedAt,
                'apply_url' => $company->website.'/apply',
                'description' => "{$companyName} is looking for a {$title} to join its team. ".self::DESCRIPTION,
                'requirements' => self::REQUIREMENTS,
                'role' => self::ROLE,
            ]);
        }

        $this->command?->info(JobListing::query()->count().' job listings in the database.');
    }

    // Filler copy, as in the designs.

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
