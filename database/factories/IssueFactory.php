<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class IssueFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'description' => fake()->sentences(3, true),
            'status' => fake()->randomElement(['open', 'closed']),
        ];
    }

    public function configure()
    {
        return $this->for(Project::inRandomOrder()->firstOrFail());
    }
}

