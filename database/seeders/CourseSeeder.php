<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\StudyYear;
use App\Models\Teacher;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'title' => 'Advanced Mathematics',
                'description' => 'Comprehensive mathematics course covering algebra, geometry, and calculus fundamentals for Grade 10 students.',
                'study_year' => 'Grade 10',
                'teacher_specialization' => 'Mathematics',
                'yearly_price' => 0, // Free for MVP
                'intro_video_title' => 'Introduction to Algebra',
            ],
            [
                'title' => 'Mathematics Fundamentals',
                'description' => 'Basic mathematics concepts including geometry and algebraic thinking for Grade 9 students.',
                'study_year' => 'Grade 9',
                'teacher_specialization' => 'Mathematics',
                'yearly_price' => 0,
                'intro_video_title' => 'Basic Geometry Concepts',
            ],
            [
                'title' => 'Physics Principles',
                'description' => 'Introduction to physics covering mechanics, thermodynamics, and wave theory for Grade 11 students.',
                'study_year' => 'Grade 11',
                'teacher_specialization' => 'Physics',
                'yearly_price' => 0,
                'intro_video_title' => 'Physics Fundamentals',
            ],
            [
                'title' => 'Applied Physics',
                'description' => 'Advanced physics concepts with practical applications for Grade 12 students preparing for university.',
                'study_year' => 'Grade 12',
                'teacher_specialization' => 'Physics',
                'yearly_price' => 0,
                'intro_video_title' => 'Mechanics Introduction',
            ],
            [
                'title' => 'Chemistry Essentials',
                'description' => 'Fundamental chemistry concepts including chemical reactions, atomic structure, and periodic table.',
                'study_year' => 'Grade 10',
                'teacher_specialization' => 'Chemistry',
                'yearly_price' => 0,
                'intro_video_title' => 'Chemical Reactions Basics',
            ],
            [
                'title' => 'Arabic Language & Literature',
                'description' => 'Comprehensive Arabic language course covering grammar, literature, and writing skills.',
                'study_year' => 'Grade 11',
                'teacher_specialization' => 'Arabic Language',
                'yearly_price' => 0,
                'intro_video_title' => 'Arabic Grammar Introduction',
            ],
            [
                'title' => 'English Language Arts',
                'description' => 'English language skills development including grammar, reading comprehension, and essay writing.',
                'study_year' => 'Grade 10',
                'teacher_specialization' => 'English Language',
                'yearly_price' => 0,
                'intro_video_title' => 'English Grammar Basics',
            ],
        ];

        foreach ($courses as $courseData) {
            // Find study year
            $studyYear = StudyYear::where('name', $courseData['study_year'])->first();
            if (!$studyYear) continue;

            // Find teacher
            $teacher = Teacher::whereHas('user', function($query) use ($courseData) {
                $query->where('name', 'like', '%' . $courseData['teacher_specialization'] . '%');
            })->orWhere('specialization', $courseData['teacher_specialization'])->first();

            if (!$teacher) continue;

            // Find intro video
            $introVideo = Video::where('title', $courseData['intro_video_title'])->first();

            $course = Course::firstOrCreate(
                ['title' => $courseData['title']],
                [
                    'title' => $courseData['title'],
                    'slug' => Str::slug($courseData['title']),
                    'description' => $courseData['description'],
                    'teacher_id' => $teacher->id,
                    'study_year_id' => $studyYear->id,
                    'yearly_price' => $courseData['yearly_price'],
                    'intro_video_id' => $introVideo?->id,
                    'is_published' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}