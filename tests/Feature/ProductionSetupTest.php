<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\JobListing;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\JobListingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ProductionSetupTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_hosts_proxy_is_trusted_for_the_visitors_ip_and_https(): void
    {
        Route::get('/_proxy-check', fn (Request $request) => [
            'ip' => $request->ip(),
            'secure' => $request->isSecure(),
            'url' => url('/jobs'),
        ])->middleware('web');

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.5'])
            ->withHeaders([
                'X-Forwarded-For' => '203.0.113.7',
                'X-Forwarded-Proto' => 'https',
                'X-Forwarded-Host' => 'devjobs.example.com',
                'X-Forwarded-Port' => '443',
            ])
            ->get('/_proxy-check')
            ->assertExactJson([
                'ip' => '203.0.113.7',
                'secure' => true,
                'url' => 'https://devjobs.example.com/jobs',
            ]);
    }

    public function test_reseeding_keeps_job_ids_and_refreshes_posted_times(): void
    {
        $this->seed(JobListingSeeder::class);
        $before = JobListing::query()->orderBy('id')->pluck('posted_at', 'id');

        $this->travel(2)->days();
        $this->seed(JobListingSeeder::class);
        $after = JobListing::query()->orderBy('id')->pluck('posted_at', 'id');

        $this->assertSame(15, $after->count());
        $this->assertSame(12, Company::query()->count());
        $this->assertSame($before->keys()->all(), $after->keys()->all(), 'Job IDs, and so shared links, stay the same.');
        $this->assertTrue($after->first()->greaterThan($before->first()), '"Posted" times move forward with each deploy.');
    }

    public function test_every_seeded_company_has_a_logo_file_that_is_shown(): void
    {
        $this->seed(JobListingSeeder::class);

        $companies = Company::query()->get();
        $this->assertCount(12, $companies);

        foreach ($companies as $company) {
            $this->assertNotNull($company->logo, "{$company->name} has a logo.");
            $this->assertFileExists(public_path($company->logo), "{$company->name}'s logo file is in public/.");
            $this->assertSame($company->logo, $company->logo_url);
        }

        $this->assertSame('/images/logos/officelite.svg', JobListingSeeder::logoFor('Office Lite'));

        $job = JobListing::query()->with('company')->firstOrFail();
        $this->get('/')->assertOk()->assertSee('src="/images/logos/', false);
        $this->get(route('jobs.show', $job))->assertOk()->assertSee('src="'.$job->company->logo.'"', false);
    }

    public function test_reseeding_leaves_companies_owned_by_accounts_alone(): void
    {
        $owned = Company::factory()->ownedBy()->create(['name' => 'Mine', 'website' => 'https://example.com/scoot']);

        $this->seed(JobListingSeeder::class);

        $this->assertSame('Mine', $owned->fresh()?->name);
        $this->assertSame(0, $owned->jobListings()->count());
        $this->assertSame(1, Company::query()->where('website', 'https://example.com/scoot')->whereNull('user_id')->count());
    }

    public function test_production_seeding_creates_no_test_account(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->artisan('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true])->assertSuccessful();

        $this->assertSame(0, User::query()->count());
        $this->assertSame(15, JobListing::query()->count());
    }

    public function test_starting_a_demo_clears_out_expired_ones(): void
    {
        config(['demo.enabled' => true, 'demo.max_accounts' => 1]);
        $expired = User::factory()->demo(now()->subMinute())->create();

        $this->post(route('demo.store'))->assertRedirect(route('dashboard'));

        $this->assertModelMissing($expired);
        $this->assertSame(1, User::query()->count(), 'The expired account no longer counts toward the cap.');
    }
}
