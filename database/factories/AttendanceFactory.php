<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Join;
use App\Models\Meet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'statusAbsen' => $this->faker->randomElement(['masuk', 'ijin', 'absen']),
            'score' => $this->faker->numberBetween(0, 100),
            'join_id' => Join::factory(),
            'meet_id' => Meet::factory(),
        ];
    }
}