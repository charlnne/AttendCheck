<?php

namespace Database\Factories;

use App\Models\Classes;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Classes>
 */
class ClassesFactory extends Factory
{
    protected $model = Classes::class;

    public function definition()
    {
        return [
            'className' => $this->faker->randomElement(['Class A', 'Class B', 'Class C']),
            'year' => $this->faker->year(),
            'subject_id' => Subject::factory(), // Ensure this is set correctly
        ];
    }
}