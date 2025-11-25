<?php

namespace Database\Seeders;

use App\Models\StudyYear;
use Illuminate\Database\Seeder;

class StudyYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $studyYears = [
            [
                'name' => 'Grade 1',
                'description' => 'First grade curriculum for ages 6-7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Grade 2',
                'description' => 'Second grade curriculum for ages 7-8',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Grade 3',
                'description' => 'Third grade curriculum for ages 8-9',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Grade 4',
                'description' => 'Fourth grade curriculum for ages 9-10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Grade 5',
                'description' => 'Fifth grade curriculum for ages 10-11',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Grade 6',
                'description' => 'Sixth grade curriculum for ages 11-12',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Grade 7',
                'description' => 'Seventh grade curriculum for ages 12-13',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Grade 8',
                'description' => 'Eighth grade curriculum for ages 13-14',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Grade 9',
                'description' => 'Ninth grade curriculum for ages 14-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Grade 10',
                'description' => 'Tenth grade curriculum for ages 15-16',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Grade 11',
                'description' => 'Eleventh grade curriculum for ages 16-17',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Grade 12',
                'description' => 'Twelfth grade curriculum for ages 17-18',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($studyYears as $studyYear) {
            StudyYear::firstOrCreate(
                ['name' => $studyYear['name']],
                $studyYear
            );
        }
    }
}