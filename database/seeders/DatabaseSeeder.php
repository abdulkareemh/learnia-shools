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
        $this->call([
            StudyYearSeeder::class,
            UserSeeder::class,
            VideoSeeder::class,
            CourseSeeder::class,
            LessonSeeder::class,
            ExamSeeder::class,
            CourseEnrollmentSeeder::class,
            RatingSeeder::class,
            AnnouncementSeeder::class,
        ]);
    }
}
