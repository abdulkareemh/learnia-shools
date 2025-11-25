<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * POST /api/courses/{courseId}/enroll
     * Enroll student in a course
     */
    public function enroll(int $courseId, Request $request): JsonResponse
    {
        try {
            $student = $request->user();

            $course = Course::find($courseId);
            if (!$course) {
                return ApiResponse::fail('Course not found', 404);
            }

            if (!$course->is_published) {
                return ApiResponse::fail('Course is not available for enrollment', 400);
            }

            // Check if already enrolled
            $existingEnrollment = CourseEnrollment::where('student_id', $student->id)
                ->where('course_id', $courseId)
                ->first();

            if ($existingEnrollment) {
                if ($existingEnrollment->status === 'active') {
                    return ApiResponse::fail('Already enrolled in this course', 409);
                }

                // Reactivate if previously cancelled
                $existingEnrollment->update([
                    'status' => 'active',
                    'enrolled_at' => now(),
                    'expires_at' => now()->addYear(), // Yearly enrollment
                ]);

                return ApiResponse::success(
                    'Successfully re-enrolled in course',
                    new CourseResource($course->load(['studyYear', 'teacher']))
                );
            }

            // Create new enrollment
            CourseEnrollment::create([
                'student_id' => $student->id,
                'course_id' => $courseId,
                'enrolled_at' => now(),
                'expires_at' => now()->addYear(), // Yearly enrollment
                'status' => 'active',
            ]);

            return ApiResponse::success(
                'Successfully enrolled in course',
                new CourseResource($course->load(['studyYear', 'teacher']))
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Enrollment failed: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /api/my/courses
     * Get student's enrolled courses
     */
    public function myCourses(Request $request): JsonResponse
    {
        try {
            $student = $request->user();
            $perPage = $request->get('per_page', 15);

            $enrollments = $student->enrollments()
                ->where('status', 'active')
                ->where('expires_at', '>', now())
                ->with([
                    'course.studyYear',
                    'course.teacher',
                    'course.lessons' => function ($query) {
                        $query->orderBy('order');
                    }
                ])
                ->orderBy('enrolled_at', 'desc')
                ->paginate($perPage);

            $courses = $enrollments->getCollection()->map(function ($enrollment) {
                $course = $enrollment->course;

                // Add enrollment-specific data
                $courseData = new CourseResource($course);
                $courseData->additional([
                    'enrollment' => [
                        'enrolled_at' => $enrollment->enrolled_at,
                        'expires_at' => $enrollment->expires_at,
                        'status' => $enrollment->status,
                    ]
                ]);

                return $courseData;
            });

            // Maintain pagination structure
            $enrollments->setCollection($courses);

            return ApiResponse::success(
                'My courses retrieved successfully',
                $enrollments
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to retrieve courses: ' . $e->getMessage(), 500);
        }
    }
}