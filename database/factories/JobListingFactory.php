<?php

namespace Database\Factories;

use App\Enums\Contract;
use App\Models\Company;
use App\Models\JobListing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobListing>
 */
class JobListingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'title' => fake()->jobTitle(),
            'location' => fake()->country(),
            'contract' => fake()->randomElement([Contract::FullTime, Contract::PartTime]),
            'posted_at' => fake()->dateTimeBetween('-1 month'),
            'apply_url' => fn (array $attributes) => Company::query()->whereKey($attributes['company_id'])->firstOrFail()->website.'/apply',
            'description' => fake()->paragraphs(2, true),
            'requirements' => $this->section(),
            'role' => $this->section(),
        ];
    }

    public function fullTime(): static
    {
        return $this->state(['contract' => Contract::FullTime]);
    }

    public function partTime(): static
    {
        return $this->state(['contract' => Contract::PartTime]);
    }

    /**
     * @return array{content: string, items: list<string>}
     */
    private function section(): array
    {
        return [
            'content' => fake()->paragraph(4),
            'items' => array_map(fn () => fake()->sentence(), range(1, 4)),
        ];
    }
}
