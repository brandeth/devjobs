<?php

namespace App\Actions\Demo;

use App\Enums\Contract;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Creates a throwaway employer account for "Try the demo": verified, with a sample
 * company and two jobs to edit, and an expiry (config/demo.php). Its address is on
 * the reserved .invalid domain, so no email can ever be sent to it, and its password
 * is random, so nobody can sign back in once the demo's session ends.
 */
class CreateDemoAccount
{
    public function __invoke(): User
    {
        return DB::transaction(function (): User {
            $user = new User;
            $user->forceFill([
                'name' => 'Demo Employer',
                'email' => 'demo-'.Str::lower((string) Str::ulid()).'@devjobs.invalid',
                'password' => Str::password(32),
                'email_verified_at' => now(),
                'demo_expires_at' => now()->addHours(config()->integer('demo.lifetime_hours')),
            ])->save();

            $company = $user->company()->create([
                'name' => 'Demo Studio',
                'website' => 'https://example.com',
                'logo_background' => '#5964E0',
            ]);

            foreach ($this->jobs() as $job) {
                $company->jobListings()->create($job);
            }

            return $user;
        });
    }

    /** @return list<array<string, mixed>> */
    private function jobs(): array
    {
        return [
            [
                'title' => 'Frontend Developer',
                'location' => 'Remote',
                'contract' => Contract::FullTime,
                'posted_at' => now()->subHours(3),
                'apply_url' => 'https://example.com/apply',
                'description' => 'Demo Studio builds tools that help small teams plan their work. We’re looking for a frontend developer to shape how people use them every day. This is a sample job: change anything you like, or delete it.',
                'requirements' => [
                    'content' => 'You’ll work closely with design and the backend team, so clear communication matters as much as code.',
                    'items' => [
                        '2+ years building interfaces with HTML, CSS and JavaScript',
                        'Experience with a modern framework, such as Vue or React',
                        'An eye for accessibility and detail',
                    ],
                ],
                'role' => [
                    'content' => 'You’ll own features from the first sketch to release.',
                    'items' => [
                        'Build and polish new screens with the design team',
                        'Keep the interface fast and accessible',
                        'Review code and share what you learn',
                    ],
                ],
            ],
            [
                'title' => 'Laravel Developer',
                'location' => 'United Kingdom',
                'contract' => Contract::PartTime,
                'posted_at' => now()->subDays(2),
                'apply_url' => 'https://example.com/apply',
                'description' => 'Help us grow the Laravel app behind Demo Studio, three days a week. This is a sample job: change anything you like, or delete it.',
                'requirements' => [
                    'content' => 'You’re comfortable across the stack, with Laravel at its heart.',
                    'items' => [
                        'Experience with Laravel and a SQL database',
                        'Writing tests as you go',
                        'Some Livewire or Vue experience',
                    ],
                ],
                'role' => [
                    'content' => 'You’ll build features and keep the app healthy.',
                    'items' => [
                        'Build new features with the product team',
                        'Improve performance and reliability',
                        'Help plan the app’s next steps',
                    ],
                ],
            ],
        ];
    }
}
