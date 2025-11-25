<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\LessonAsset;
use App\Models\Course;
use App\Models\Video;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lessonData = [
            'Advanced Mathematics' => [
                [
                    'title' => 'Introduction to Algebra',
                    'description' => 'Basic algebraic concepts and operations',
                    'order' => 1,
                    'is_free_preview' => true,
                    'video_title' => 'Introduction to Algebra',
                    'assets' => [
                        ['title' => 'Algebra Workbook', 'type' => 'pdf', 'file_path' => 'assets/math/algebra_workbook.pdf'],
                        ['title' => 'Practice Problems', 'type' => 'pdf', 'file_path' => 'assets/math/algebra_practice.pdf'],
                    ]
                ],
                [
                    'title' => 'Geometry Fundamentals',
                    'description' => 'Basic geometric shapes and theorems',
                    'order' => 2,
                    'is_free_preview' => false,
                    'video_title' => 'Basic Geometry Concepts',
                    'assets' => [
                        ['title' => 'Geometry Guide', 'type' => 'pdf', 'file_path' => 'assets/math/geometry_guide.pdf'],
                    ]
                ],
            ],
            'Physics Principles' => [
                [
                    'title' => 'Physics Introduction',
                    'description' => 'Overview of physics principles and concepts',
                    'order' => 1,
                    'is_free_preview' => true,
                    'video_title' => 'Physics Fundamentals',
                    'assets' => [
                        ['title' => 'Physics Handbook', 'type' => 'pdf', 'file_path' => 'assets/physics/handbook.pdf'],
                    ]
                ],
                [
                    'title' => 'Mechanics Basics',
                    'description' => 'Introduction to classical mechanics',
                    'order' => 2,
                    'is_free_preview' => false,
                    'video_title' => 'Mechanics Introduction',
                    'assets' => [
                        ['title' => 'Mechanics Problems', 'type' => 'pdf', 'file_path' => 'assets/physics/mechanics_problems.pdf'],
                    ]
                ],
            ],
            'Chemistry Essentials' => [
                [
                    'title' => 'Chemical Reactions',
                    'description' => 'Understanding chemical reactions and equations',
                    'order' => 1,
                    'is_free_preview' => true,
                    'video_title' => 'Chemical Reactions Basics',
                    'assets' => [
                        ['title' => 'Reaction Guide', 'type' => 'pdf', 'file_path' => 'assets/chemistry/reactions_guide.pdf'],
                    ]
                ],
            ],
            'Arabic Language & Literature' => [
                [
                    'title' => 'Arabic Grammar',
                    'description' => 'Fundamental Arabic grammar rules',
                    'order' => 1,
                    'is_free_preview' => true,
                    'video_title' => 'Arabic Grammar Introduction',
                    'assets' => [
                        ['title' => 'Grammar Rules', 'type' => 'pdf', 'file_path' => 'assets/arabic/grammar_rules.pdf'],
                    ]
                ],
            ],
            'English Language Arts' => [
                [
                    'title' => 'English Grammar',
                    'description' => 'Basic English grammar and sentence structure',
                    'order' => 1,
                    'is_free_preview' => true,
                    'video_title' => 'English Grammar Basics',
                    'assets' => [
                        ['title' => 'Grammar Workbook', 'type' => 'pdf', 'file_path' => 'assets/english/grammar_workbook.pdf'],
                    ]
                ],
            ],
        ];

        foreach ($lessonData as $courseTitle => $lessons) {
            $course = Course::where('title', $courseTitle)->first();
            if (!$course) continue;

            foreach ($lessons as $lessonInfo) {
                $video = Video::where('title', $lessonInfo['video_title'])->first();

                $lesson = Lesson::firstOrCreate(
                    [
                        'course_id' => $course->id,
                        'title' => $lessonInfo['title']
                    ],
                    [
                        'course_id' => $course->id,
                        'title' => $lessonInfo['title'],
                        'description' => $lessonInfo['description'],
                        'order' => $lessonInfo['order'],
                        'is_free_preview' => $lessonInfo['is_free_preview'],
                        'video_id' => $video?->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

                // Create lesson assets
                foreach ($lessonInfo['assets'] as $assetData) {
                    LessonAsset::firstOrCreate(
                        [
                            'lesson_id' => $lesson->id,
                            'title' => $assetData['title']
                        ],
                        [
                            'lesson_id' => $lesson->id,
                            'type' => $assetData['type'],
                            'title' => $assetData['title'],
                            'file_path' => $assetData['file_path'],
                            'file_size' => rand(500000, 5000000), // Random file size between 500KB - 5MB
                            'download_count' => 0,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        }
    }
}