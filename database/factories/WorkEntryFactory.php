<?php

namespace Database\Factories;

use App\Models\WorkEntry;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
/**
 * @extends Factory<WorkEntry>
 */
class WorkEntryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'role' => 'employee',
            ]),
            'work_date' => fake()->unique()->date(),
            'hours' => fake()->randomFloat(1, 1, 8),
            'created_by' => User::factory()->state([
                'role' => 'supervisor',
            ]),
        ];
    }
}
