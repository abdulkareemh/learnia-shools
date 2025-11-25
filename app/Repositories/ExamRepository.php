<?php

namespace App\Repositories;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ExamRepository extends BaseRepository
{
    public function __construct(Exam $model)
    {
        parent::__construct($model);
    }

    /**
     * Get course exams
     */
    public function getCourseExams(int $courseId): Collection
    {
        return $this->query()
            ->where('course_id', $courseId)
            ->where('is_active', true)
            ->with(['questions'])
            ->orderBy('created_at')
            ->get();
    }

    /**
     * Get exam with questions
     */
    public function findWithQuestions(int $id): ?Exam
    {
        return $this->query()
            ->with(['questions' => function ($query) {
                $query->orderBy('order');
            }, 'course'])
            ->find($id);
    }

    /**
     * Create exam attempt
     */
    public function createAttempt(int $examId, int $studentId): ExamAttempt
    {
        return ExamAttempt::create([
            'exam_id' => $examId,
            'student_id' => $studentId,
            'started_at' => now(),
            'status' => 'in_progress',
        ]);
    }

    /**
     * Get student's attempt
     */
    public function getAttempt(int $attemptId, int $studentId): ?ExamAttempt
    {
        return ExamAttempt::with(['exam.questions'])
            ->where('id', $attemptId)
            ->where('student_id', $studentId)
            ->first();
    }

    /**
     * Submit exam attempt
     */
    public function submitAttempt(int $attemptId, array $answers): ExamAttempt
    {
        $attempt = ExamAttempt::with('exam.questions')->findOrFail($attemptId);

        $score = $this->calculateScore($attempt->exam, $answers);

        $attempt->update([
            'answers' => json_encode($answers),
            'score' => $score,
            'total_marks' => $attempt->exam->total_marks,
            'completed_at' => now(),
            'status' => 'completed',
        ]);

        return $attempt;
    }

    /**
     * Calculate exam score
     */
    private function calculateScore(Exam $exam, array $answers): int
    {
        $score = 0;

        foreach ($exam->questions as $question) {
            $userAnswer = $answers[$question->id] ?? null;

            if ($userAnswer && $userAnswer === $question->correct_answer) {
                $score += $question->marks;
            }
        }

        return $score;
    }

    /**
     * Get student's exam attempts
     */
    public function getStudentAttempts(int $studentId, int $examId): Collection
    {
        return ExamAttempt::where('student_id', $studentId)
            ->where('exam_id', $examId)
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Check if student can take exam (enrollment validation)
     */
    public function canStudentTakeExam(int $studentId, int $examId): bool
    {
        $exam = $this->find($examId);
        if (!$exam) return false;

        // Check if student is enrolled in the course
        return $exam->course->enrollments()
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->exists();
    }
}