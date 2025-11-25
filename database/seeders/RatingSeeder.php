<?php

namespace Database\Seeders;

use App\Models\Rating;
use App\Models\CourseEnrollment;
use Illuminate\Database\Seeder;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $enrollments = CourseEnrollment::with(['student.user', 'course'])->get();

        $comments = [
            'Excellent course! Very helpful and well-structured.',
            'Great teacher, clear explanations.',
            'Good content but could use more examples.',
            'Amazing course! Highly recommend.',
            'Very comprehensive and easy to follow.',
            'Perfect for my level. Thank you!',
            'Could be improved with more practice problems.',
            'Excellent teaching methodology.',
            'Very satisfied with the course quality.',
            'Good course overall, learned a lot.',
        ];

        // Create ratings for about 60% of enrollments
        $enrollmentsToRate = $enrollments->random($enrollments->count() * 0.6);

        foreach ($enrollmentsToRate as $enrollment) {
            Rating::firstOrCreate(
                [
                    'student_id' => $enrollment->student_id,
                    'course_id' => $enrollment->course_id,
                ],
                [
                    'student_id' => $enrollment->student_id,
                    'course_id' => $enrollment->course_id,
                    'stars' => rand(3, 5), // Ratings between 3-5 stars
                    'comment' => $comments[array_rand($comments)],
                    'created_at' => now()->subDays(rand(1, 20)),
                    'updated_at' => now()->subDays(rand(1, 20)),
                ]
            );
        }
    }
}