<?php

namespace Database\Factories;

use App\Models\Classes;
use App\Models\Meet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Meet>
 */
class MeetFactory extends Factory
{
    protected $model = Meet::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date' => $this->faker->date(),
            'topic' => $this->faker->text(),
            'classes_id' => Classes::factory(), // Ensure this is set correctly
        ];
    }
}