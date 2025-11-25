<?php

namespace Database\Seeders;

use App\Models\CourseEnrollment;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Seeder;

class CourseEnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::with('user')->get();
        $courses = Course::all();

        if ($students->isEmpty() || $courses->isEmpty()) {
            return;
        }

        // Enroll each student in 2-3 random courses
        foreach ($students as $student) {
            $randomCourses = $courses->random(rand(2, 3));

            foreach ($randomCourses as $course) {
                CourseEnrollment::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'course_id' => $course->id,
                    ],
                    [
                        'student_id' => $student->id,
                        'course_id' => $course->id,
                        'enrolled_at' => now()->subDays(rand(1, 30)),
                        'expires_at' => now()->addYear(),
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}