<?php

namespace Database\Factories;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use App\Services\ProjectProfileSuggester;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $teamSize = fake()->numberBetween(4, 8);
        $durationWeeks = fake()->numberBetween(7, 16);
        $hasExternalCustomer = false;
        $hasContract = false;
        $criticality = ProjectCriticality::Medium;

        $suggested = app(ProjectProfileSuggester::class)->suggest(
            teamSize: $teamSize,
            durationWeeks: $durationWeeks,
            hasExternalCustomer: $hasExternalCustomer,
            hasContract: $hasContract,
            criticality: $criticality,
        );

        return [
            'key' => strtoupper(fake()->unique()->lexify('???').fake()->numberBetween(10, 99)),
            'name' => Str::title(fake()->words(3, true)),
            'objective' => fake()->sentence(12),
            'team_size' => $teamSize,
            'duration_weeks' => $durationWeeks,
            'has_external_customer' => $hasExternalCustomer,
            'has_contract' => $hasContract,
            'criticality' => $criticality,
            'suggested_profile' => $suggested,
            'profile' => $suggested,
            'status' => ProjectStatus::Draft,
            'created_by' => User::factory()->projectManager(),
            'activated_at' => null,
        ];
    }

    public function lite(): static
    {
        return $this->state(fn (array $attributes) => [
            'team_size' => 3,
            'duration_weeks' => 4,
            'has_external_customer' => false,
            'has_contract' => false,
            'criticality' => ProjectCriticality::Low,
            'suggested_profile' => ProjectProfile::Lite,
            'profile' => ProjectProfile::Lite,
        ]);
    }

    public function standard(): static
    {
        return $this->state(fn (array $attributes) => [
            'team_size' => 5,
            'duration_weeks' => 10,
            'has_external_customer' => false,
            'has_contract' => false,
            'criticality' => ProjectCriticality::Medium,
            'suggested_profile' => ProjectProfile::Standard,
            'profile' => ProjectProfile::Standard,
        ]);
    }

    public function formal(): static
    {
        return $this->state(fn (array $attributes) => [
            'team_size' => 8,
            'duration_weeks' => 20,
            'has_external_customer' => true,
            'has_contract' => true,
            'criticality' => ProjectCriticality::High,
            'suggested_profile' => ProjectProfile::Formal,
            'profile' => ProjectProfile::Formal,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProjectStatus::Draft,
            'activated_at' => null,
        ]);
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProjectStatus::Active,
            'activated_at' => now(),
        ]);
    }
}
