<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        ini_set('memory_limit', '512M');

        $this->call([
            SubjectSeeder::class,
            DosenSeeder::class,
            StudentSeeder::class,
            ClassesSeeder::class,
           
        ]);
    }
}