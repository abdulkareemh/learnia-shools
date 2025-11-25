<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Question;
use App\Models\Course;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $examData = [
            'Advanced Mathematics' => [
                [
                    'title' => 'Algebra Assessment',
                    'description' => 'Test your knowledge of algebraic concepts',
                    'total_marks' => 100,
                    'duration_minutes' => 60,
                    'questions' => [
                        [
                            'question_text' => 'What is the value of x in the equation 2x + 5 = 15?',
                            'type' => 'mcq',
                            'options' => ['5', '10', '7.5', '3'],
                            'correct_answer' => '5',
                            'marks' => 10,
                        ],
                        [
                            'question_text' => 'Is the equation x² + 4x + 4 = (x + 2)² true?',
                            'type' => 'true_false',
                            'options' => ['True', 'False'],
                            'correct_answer' => 'True',
                            'marks' => 10,
                        ],
                        [
                            'question_text' => 'Which of the following is a quadratic equation?',
                            'type' => 'mcq',
                            'options' => ['x + 2 = 0', '2x + 3y = 5', 'x² + 3x + 2 = 0', '√x = 4'],
                            'correct_answer' => 'x² + 3x + 2 = 0',
                            'marks' => 10,
                        ],
                    ]
                ]
            ],
            'Physics Principles' => [
                [
                    'title' => 'Mechanics Quiz',
                    'description' => 'Basic mechanics principles assessment',
                    'total_marks' => 80,
                    'duration_minutes' => 45,
                    'questions' => [
                        [
                            'question_text' => 'What is the unit of force in the SI system?',
                            'type' => 'mcq',
                            'options' => ['Joule', 'Newton', 'Watt', 'Pascal'],
                            'correct_answer' => 'Newton',
                            'marks' => 20,
                        ],
                        [
                            'question_text' => 'Does Newton\'s first law state that an object at rest stays at rest unless acted upon by a force?',
                            'type' => 'true_false',
                            'options' => ['True', 'False'],
                            'correct_answer' => 'True',
                            'marks' => 20,
                        ],
                    ]
                ]
            ],
            'Chemistry Essentials' => [
                [
                    'title' => 'Chemical Reactions Test',
                    'description' => 'Assessment of chemical reaction knowledge',
                    'total_marks' => 90,
                    'duration_minutes' => 50,
                    'questions' => [
                        [
                            'question_text' => 'What is the chemical symbol for water?',
                            'type' => 'mcq',
                            'options' => ['H₂O', 'HO₂', 'H₃O', 'OH₂'],
                            'correct_answer' => 'H₂O',
                            'marks' => 15,
                        ],
                        [
                            'question_text' => 'Is combustion an example of a chemical reaction?',
                            'type' => 'true_false',
                            'options' => ['True', 'False'],
                            'correct_answer' => 'True',
                            'marks' => 15,
                        ],
                    ]
                ]
            ]
        ];

        foreach ($examData as $courseTitle => $exams) {
            $course = Course::where('title', $courseTitle)->first();
            if (!$course) continue;

            foreach ($exams as $examInfo) {
                $exam = Exam::firstOrCreate(
                    [
                        'course_id' => $course->id,
                        'title' => $examInfo['title']
                    ],
                    [
                        'course_id' => $course->id,
                        'title' => $examInfo['title'],
                        'description' => $examInfo['description'],
                        'total_marks' => $examInfo['total_marks'],
                        'duration_minutes' => $examInfo['duration_minutes'],
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

                // Create questions
                foreach ($examInfo['questions'] as $order => $questionData) {
                    Question::firstOrCreate(
                        [
                            'exam_id' => $exam->id,
                            'question_text' => $questionData['question_text']
                        ],
                        [
                            'exam_id' => $exam->id,
                            'question_text' => $questionData['question_text'],
                            'type' => $questionData['type'],
                            'options' => json_encode($questionData['options']),
                            'correct_answer' => $questionData['correct_answer'],
                            'marks' => $questionData['marks'],
                            'order' => $order + 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        }
    }
}