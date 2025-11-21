<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\examAllocation>
 */
class ExamAllocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'exam_id' => \App\Models\Exam::factory(),
            'mahasiswa_id' => \App\Models\User::factory()->state(['role' => 'mahasiswa']),
            'room_id' => \App\Models\Room::factory(),
            'status' => fake()->randomElement(['scheduled', 'present', 'absent']),
        ];
    }
}
