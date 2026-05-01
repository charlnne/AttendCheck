<?php

namespace Database\Seeders;

use App\Models\Classes;
use App\Models\Dosen;
use App\Models\Join;
use App\Models\Meet;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Attendance;
use App\Models\Schedule;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ClassesSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $subjects = Subject::all();
        $students = Student::all();

        foreach ($subjects as $subject) {
            Classes::factory(5)->create(['subject_id' => $subject->id])->each(function ($class) use ($subject, $students, $faker) {
                // Attach 2 dosens to the subject, ensuring a maximum of 2 lecturers per subject
                $currentLecturers = $subject->dosens()->count();
                $remainingSlots = max(0, 2 - $currentLecturers);
                if ($remainingSlots > 0) {
                    $dosens = Dosen::inRandomOrder()->take($remainingSlots)->get();
                    $subject->dosens()->syncWithoutDetaching($dosens->pluck('id')->toArray());
                }

                // Create and attach 2 schedules to each class
                $schedules = Schedule::factory(2)->create();
                $class->schedules()->attach($schedules->pluck('id')->toArray());

                // Create 8 meets for each class
                $meets = Meet::factory(8)->create(['classes_id' => $class->id]);

                // Assign students to classes ensuring one class per subject
                $students->random(min(11, $students->count()))->each(function ($student) use ($class, $subject, $meets, $faker) {
                    // Check if the student is already assigned to a class for this subject
                    $existingJoin = Join::where('student_id', $student->id)
                                        ->where('subject_id', $subject->id)
                                        ->first();

                    if (!$existingJoin) {
                        $join = Join::factory()->create([
                            'student_id' => $student->id,
                            'classes_id' => $class->id,
                            'subject_id' => $subject->id,
                        ]);

                        // Randomize attendance and scores for each meet
                        foreach ($meets as $meet) {
                            Attendance::factory()->create([
                                'join_id' => $join->id,
                                'meet_id' => $meet->id,
                                'statusAbsen' => $faker->randomElement(['masuk', 'ijin', 'absen']),
                                'score' => $faker->numberBetween(0, 100),
                            ]);
                        }
                    }
                });
            });
        }
    }
}