<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Course;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = Course::all();

        $announcementData = [
            [
                'title' => 'Course Schedule Update',
                'content' => 'Please note that the upcoming lesson has been rescheduled to next week due to technical maintenance.',
            ],
            [
                'title' => 'New Practice Materials Available',
                'content' => 'We have added new practice problems and worksheets to help you better understand the concepts covered in this course.',
            ],
            [
                'title' => 'Exam Announcement',
                'content' => 'The mid-term exam will be held next Friday. Please review all materials covered in the first half of the course.',
            ],
            [
                'title' => 'Additional Resources',
                'content' => 'We have uploaded additional reference materials and books to supplement your learning experience.',
            ],
            [
                'title' => 'Study Group Formation',
                'content' => 'Students are encouraged to form study groups. Please coordinate with your classmates for better learning outcomes.',
            ],
        ];

        foreach ($courses as $course) {
            // Create 2-3 random announcements per course
            $selectedAnnouncements = collect($announcementData)->random(rand(2, 3));

            foreach ($selectedAnnouncements as $announcementInfo) {
                Announcement::firstOrCreate(
                    [
                        'course_id' => $course->id,
                        'title' => $announcementInfo['title']
                    ],
                    [
                        'course_id' => $course->id,
                        'title' => $announcementInfo['title'],
                        'content' => $announcementInfo['content'],
                        'published_at' => now()->subDays(rand(1, 15)),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}