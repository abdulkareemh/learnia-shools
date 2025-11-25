<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LessonResource;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonAsset;
use App\Models\LessonProgress;
use App\Services\VideoWatermarkService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    /**
     * GET /api/my/courses/{courseId}/lessons
     * Get lessons for enrolled course
     */
    public function courseContent(int $courseId, Request $request): JsonResponse
    {
        try {
            $student = $request->user();

            // Check enrollment
            $enrollment = $student->enrollments()
                ->where('course_id', $courseId)
                ->where('status', 'active')
                ->first();

            if (!$enrollment) {
                return ApiResponse::fail('Not enrolled in this course', 403);
            }

            $course = Course::with([
                'lessons' => function ($query) {
                    $query->orderBy('order');
                },
                'lessons.video',
                'lessons.assets'
            ])->find($courseId);

            if (!$course) {
                return ApiResponse::fail('Course not found', 404);
            }

            return ApiResponse::success(
                'Course content retrieved successfully',
                [
                    'course' => [
                        'id' => $course->id,
                        'title' => $course->title,
                        'description' => $course->description,
                    ],
                    'lessons' => LessonResource::collection($course->lessons),
                    'total_lessons' => $course->lessons->count(),
                ]
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to retrieve course content: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /api/lessons/{id}
     * Get lesson details (enrolled students only)
     */
    public function show(int $id, Request $request): JsonResponse
    {
        try {
            $student = $request->user();

            $lesson = Lesson::with(['video', 'assets', 'course'])->find($id);
            if (!$lesson) {
                return ApiResponse::fail('Lesson not found', 404);
            }

            // Check if student can access lesson
            if (!$lesson->is_free_preview) {
                $enrollment = $student->enrollments()
                    ->where('course_id', $lesson->course_id)
                    ->where('status', 'active')
                    ->first();

                if (!$enrollment) {
                    return ApiResponse::fail('Access denied. Enroll in course to view this lesson.', 403);
                }
            }

            return ApiResponse::success(
                'Lesson details retrieved successfully',
                new LessonResource($lesson)
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to retrieve lesson: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /api/lessons/{id}/video-url
     * Get signed video URL for lesson with watermark (NFR-2)
     */
    public function getVideoUrl(int $id, Request $request): JsonResponse
    {
        try {
            $student = $request->user();

            $lesson = Lesson::with(['video', 'course'])->find($id);
            if (!$lesson) {
                return ApiResponse::fail('Lesson not found', 404);
            }

            if (!$lesson->video) {
                return ApiResponse::fail('No video available for this lesson', 404);
            }

            // Check access
            if (!$lesson->is_free_preview) {
                $enrollment = $student->enrollments()
                    ->where('course_id', $lesson->course_id)
                    ->where('status', 'active')
                    ->first();

                if (!$enrollment) {
                    return ApiResponse::fail('Access denied. Enroll in course to view this video.', 403);
                }
            }

            // NFR-2: Generate watermarked video URL
            $watermarkService = new VideoWatermarkService();
            $videoUrl = $watermarkService->generateWatermarkedUrl($lesson->video, $student);

            return ApiResponse::success(
                'Video URL generated successfully',
                [
                    'video_url' => $videoUrl,
                    'expires_in' => 3600, // seconds
                    'video_duration' => $lesson->video->duration,
                    'watermark' => [
                        'enabled' => true,
                        'text' => $student->name . ' - ' . substr($student->phone, 0, 2) . 'XXXX' . substr($student->phone, -2),
                        'position' => 'bottom-right',
                    ],
                ]
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to generate video URL: ' . $e->getMessage(), 500);
        }
    }

    /**
     * POST /api/lessons/{id}/progress
     * Update lesson progress
     */
    public function updateProgress(int $id, Request $request): JsonResponse
    {
        try {
            $student = $request->user();

            $request->validate([
                'progress_percentage' => 'required|numeric|min:0|max:100',
                'watch_time_seconds' => 'nullable|integer|min:0',
            ]);

            $lesson = Lesson::find($id);
            if (!$lesson) {
                return ApiResponse::fail('Lesson not found', 404);
            }

            // Check enrollment
            $enrollment = $student->enrollments()
                ->where('course_id', $lesson->course_id)
                ->where('status', 'active')
                ->first();

            if (!$enrollment) {
                return ApiResponse::fail('Not enrolled in this course', 403);
            }

            $progressData = [
                'student_id' => $student->id,
                'lesson_id' => $id,
                'progress_percentage' => $request->progress_percentage,
                'watch_time_seconds' => $request->watch_time_seconds ?? 0,
                'is_completed' => $request->progress_percentage >= 80, // 80% completion threshold
                'last_watched_at' => now(),
            ];

            LessonProgress::updateOrCreate(
                ['student_id' => $student->id, 'lesson_id' => $id],
                $progressData
            );

            return ApiResponse::success('Progress updated successfully');

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to update progress: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /api/assets/{assetId}/download
     * Download lesson asset (PDF, etc.) - Streamed with authentication
     */
    public function downloadAsset(int $assetId, Request $request)
    {
        try {
            $student = $request->user();

            $asset = LessonAsset::with(['lesson.course'])->find($assetId);
            if (!$asset) {
                return ApiResponse::fail('Asset not found', 404);
            }

            // Check access
            $enrollment = $student->enrollments()
                ->where('course_id', $asset->lesson->course_id)
                ->where('status', 'active')
                ->first();

            if (!$enrollment && !$asset->lesson->is_free_preview) {
                return ApiResponse::fail('Access denied. Enroll in course to download this asset.', 403);
            }

            if (!$asset->file_path || !Storage::exists($asset->file_path)) {
                return ApiResponse::fail('Asset file not found', 404);
            }

            // Update download count
            $asset->increment('download_count');

            // SECURE: Stream file directly with authentication
            // This prevents unauthorized access via direct URLs
            return Storage::download(
                $asset->file_path,
                $asset->title . '.' . pathinfo($asset->file_path, PATHINFO_EXTENSION),
                [
                    'Content-Type' => Storage::mimeType($asset->file_path),
                    'Content-Disposition' => 'attachment; filename="' . $asset->title . '"',
                ]
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to download asset: ' . $e->getMessage(), 500);
        }
    }
}