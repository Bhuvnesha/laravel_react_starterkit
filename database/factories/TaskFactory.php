<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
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
            'title' => fake()->sentence(4),           // e.g. "Finish Laravel tutorial"
            'description' => fake()->paragraph(),     // realistic description
            'completed' => fake()->boolean(30),       // 30% chance true
            'created_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }

    /**
     * Seed the database with around 50 records.
     *
     * @return void
     */
    public static function seedDatabase()
    {
        factory(Task::class, 50)->create();
    }
}
