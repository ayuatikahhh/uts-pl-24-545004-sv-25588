<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\Interview;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Interview>
 */
class InterviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_id' => Application::factory()->state(['status' => 'interview']),
            'scheduled_at' => fake()->dateTimeBetween('+1 day', '+1 month')->format('Y-m-d H:i'),
            'note' => fake()->optional()->sentence(4),
        ];
    }
}