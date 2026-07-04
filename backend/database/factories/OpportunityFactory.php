<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OpportunityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => 'فرصة تدريب تعاوني',
            'description' => fake()->paragraph(),
            'city' => fake()->randomElement(['الرياض', 'جدة', 'الدمام']),
            'training_mode' => fake()->randomElement(['حضوري', 'عن بعد', 'هجين']),
            'duration_months' => fake()->numberBetween(3, 6),
            'seats' => fake()->numberBetween(2, 12),
            'monthly_reward' => fake()->numberBetween(1000, 3500),
            'application_deadline' => now()->addMonth(),
            'start_date' => now()->addMonths(2),
            'status' => 'published',
        ];
    }
}
