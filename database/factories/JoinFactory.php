<?php

namespace Database\Factories;

use App\Models\Classes;
use App\Models\Join;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Join>
 */
class JoinFactory extends Factory
{
    protected $model = Join::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'score' => $this->faker->numberBetween(0, 100),
            'student_id' => Student::factory(),
            'classes_id' => Classes::factory(),
            'subject_id' => Subject::factory(),
        ];
    }
}