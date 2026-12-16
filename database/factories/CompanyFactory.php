<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'name' => $name,
            // example.com, so generated data never links to a real company.
            'website' => 'https://example.com/'.Str::slug($name),
            'logo' => null,
            'logo_background' => fake()->hexColor(),
        ];
    }

    /** A company managed by a user (a new one unless given). */
    public function ownedBy(?User $user = null): static
    {
        return $this->for($user ?? User::factory(), 'user');
    }
}
