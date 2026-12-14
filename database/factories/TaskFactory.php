<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => CategoryFactory::new(),
            'title' => fake()->sentence(4),
            'notes' => fake()->optional()->sentence(),
            'is_completed' => fake()->boolean(25),
            'due_date' => fake()->optional()->dateTimeBetween('now', '+2 weeks'),
        ];
    }
}
