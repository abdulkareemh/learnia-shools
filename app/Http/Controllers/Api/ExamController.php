<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExamResource;
use App\Http\Resources\ExamAttemptResource;
use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    /**
     * GET /api/courses/{id}/exams
     * Get exams for a course
     */
    public function index(int $courseId, Request $request): JsonResponse
    {
        try {
            $student = $request->user();

            $course = Course::find($courseId);
            if (!$course) {
                return ApiResponse::fail('Course not found', 404);
            }

            // Check enrollment for non-preview content
            $enrollment = $student->enrollments()
                ->where('course_id', $courseId)
                ->where('status', 'active')
                ->first();

            if (!$enrollment) {
                return ApiResponse::fail('Not enrolled in this course', 403);
            }

            $exams = Exam::where('course_id', $courseId)
                ->where('is_active', true)
                ->with(['questions'])
                ->orderBy('created_at')
                ->get();

            return ApiResponse::success(
                'Course exams retrieved successfully',
                ExamResource::collection($exams)
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to retrieve exams: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /api/exams/{id}
     * Get exam details with questions
     */
    public function show(int $id, Request $request): JsonResponse
    {
        try {
            $student = $request->user();

            $exam = Exam::with(['questions.options', 'course'])->find($id);
            if (!$exam) {
                return ApiResponse::fail('Exam not found', 404);
            }

            if (!$exam->is_active) {
                return ApiResponse::fail('Exam is not available', 400);
            }

            // Check enrollment
            $enrollment = $student->enrollments()
                ->where('course_id', $exam->course_id)
                ->where('status', 'active')
                ->first();

            if (!$enrollment) {
                return ApiResponse::fail('Not enrolled in this course', 403);
            }

            return ApiResponse::success(
                'Exam details retrieved successfully',
                new ExamResource($exam)
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to retrieve exam: ' . $e->getMessage(), 500);
        }
    }

    /**
     * POST /api/exams/{id}/attempts
     * Start new exam attempt
     */
    public function startAttempt(int $id, Request $request): JsonResponse
    {
        try {
            $student = $request->user();

            $exam = Exam::with(['course'])->find($id);
            if (!$exam) {
                return ApiResponse::fail('Exam not found', 404);
            }

            if (!$exam->is_active) {
                return ApiResponse::fail('Exam is not available', 400);
            }

            // Check enrollment
            $enrollment = $student->enrollments()
                ->where('course_id', $exam->course_id)
                ->where('status', 'active')
                ->first();

            if (!$enrollment) {
                return ApiResponse::fail('Not enrolled in this course', 403);
            }

            // Check if there's an active attempt
            $activeAttempt = ExamAttempt::where('student_id', $student->id)
                ->where('exam_id', $id)
                ->where('status', 'in_progress')
                ->first();

            if ($activeAttempt) {
                return ApiResponse::success(
                    'Active attempt found',
                    new ExamAttemptResource($activeAttempt)
                );
            }

            // Create new attempt
            $attempt = ExamAttempt::create([
                'student_id' => $student->id,
                'exam_id' => $id,
                'started_at' => now(),
                'expires_at' => now()->addMinutes($exam->duration_minutes),
                'status' => 'in_progress',
                'answers' => [],
            ]);

            return ApiResponse::success(
                'Exam attempt started successfully',
                new ExamAttemptResource($attempt->load('exam'))
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to start exam attempt: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /api/attempts/{id}
     * Get exam attempt details
     */
    public function getAttempt(int $id, Request $request): JsonResponse
    {
        try {
            $student = $request->user();

            $attempt = ExamAttempt::with(['exam.questions.options'])
                ->where('id', $id)
                ->where('student_id', $student->id)
                ->first();

            if (!$attempt) {
                return ApiResponse::fail('Attempt not found', 404);
            }

            return ApiResponse::success(
                'Attempt details retrieved successfully',
                new ExamAttemptResource($attempt)
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to retrieve attempt: ' . $e->getMessage(), 500);
        }
    }

    /**
     * POST /api/attempts/{id}/submit
     * Submit exam attempt answers
     */
    public function submitAttempt(int $id, Request $request): JsonResponse
    {
        try {
            $student = $request->user();

            $request->validate([
                'answers' => 'required|array',
                'answers.*' => 'required|array',
                'answers.*.question_id' => 'required|exists:questions,id',
                'answers.*.answer' => 'required|string',
            ]);

            $attempt = ExamAttempt::with(['exam.questions'])
                ->where('id', $id)
                ->where('student_id', $student->id)
                ->first();

            if (!$attempt) {
                return ApiResponse::fail('Attempt not found', 404);
            }

            if ($attempt->status !== 'in_progress') {
                return ApiResponse::fail('Attempt already submitted', 400);
            }

            if (now()->greaterThan($attempt->expires_at)) {
                return ApiResponse::fail('Attempt time expired', 400);
            }

            // Calculate score
            $answers = $request->answers;
            $totalQuestions = $attempt->exam->questions->count();
            $correctAnswers = 0;

            foreach ($answers as $answer) {
                $question = Question::find($answer['question_id']);
                if ($question && $question->correct_answer === $answer['answer']) {
                    $correctAnswers++;
                }
            }

            $scorePercentage = $totalQuestions > 0 ? round(($correctAnswers / $totalQuestions) * 100, 2) : 0;
            $totalMarks = $attempt->exam->total_marks;
            $earnedMarks = round(($scorePercentage / 100) * $totalMarks, 2);

            // Update attempt
            $attempt->update([
                'answers' => $answers,
                'submitted_at' => now(),
                'score_percentage' => $scorePercentage,
                'earned_marks' => $earnedMarks,
                'status' => 'completed',
            ]);

            return ApiResponse::success(
                'Exam submitted successfully',
                [
                    'attempt_id' => $attempt->id,
                    'score_percentage' => $scorePercentage,
                    'earned_marks' => $earnedMarks,
                    'total_marks' => $totalMarks,
                    'correct_answers' => $correctAnswers,
                    'total_questions' => $totalQuestions,
                    'submitted_at' => $attempt->submitted_at,
                ]
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to submit exam: ' . $e->getMessage(), 500);
        }
    }
}