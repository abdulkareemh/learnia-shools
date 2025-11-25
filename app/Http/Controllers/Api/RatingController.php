<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreRatingRequest;
use App\Http\Resources\RatingResource;
use App\Models\Course;
use App\Models\Rating;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    /**
     * GET /api/courses/{id}/ratings
     * Get ratings for a specific course
     */
    public function index(int $courseId, Request $request): JsonResponse
    {
        try {
            $course = Course::find($courseId);
            if (!$course) {
                return ApiResponse::fail('Course not found', 404);
            }

            $perPage = $request->get('per_page', 15);
            $ratings = Rating::where('course_id', $courseId)
                ->where('is_visible', true)
                ->with(['student'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return ApiResponse::success(
                'Course ratings retrieved successfully',
                RatingResource::collection($ratings)
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to retrieve ratings: ' . $e->getMessage(), 500);
        }
    }

    /**
     * POST /api/courses/{courseId}/ratings
     * Create or update rating for a course
     */
    public function store(int $courseId, StoreRatingRequest $request): JsonResponse
    {
        try {
            $student = $request->user();

            $course = Course::find($courseId);
            if (!$course) {
                return ApiResponse::fail('Course not found', 404);
            }

            // Check if student is enrolled in the course
            $enrollment = $student->enrollments()
                ->where('course_id', $courseId)
                ->where('status', 'active')
                ->first();

            if (!$enrollment) {
                return ApiResponse::fail('You must be enrolled in this course to rate it', 403);
            }

            $data = $request->validated();

            // Create or update rating
            $rating = Rating::updateOrCreate(
                [
                    'course_id' => $courseId,
                    'student_id' => $student->id,
                ],
                [
                    'teacher_id' => $course->teacher_id,
                    'stars' => $data['stars'],
                    'comment' => $data['comment'] ?? null,
                    'is_visible' => true,
                ]
            );

            return ApiResponse::success(
                'Rating submitted successfully',
                new RatingResource($rating->load('student'))
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to submit rating: ' . $e->getMessage(), 500);
        }
    }
}