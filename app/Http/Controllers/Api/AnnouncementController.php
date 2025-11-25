<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnnouncementResource;
use App\Models\Announcement;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * GET /api/announcements
     * Get all global announcements and course-specific ones for enrolled courses
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            $student = $request->user();

            $query = Announcement::query()
                ->where('published_at', '<=', now())
                ->where(function ($q) use ($student) {
                    // Global announcements
                    $q->where('audience', 'global');

                    // Course-specific announcements for enrolled courses (if authenticated)
                    if ($student) {
                        $enrolledCourseIds = $student->enrollments()
                            ->where('status', 'active')
                            ->pluck('course_id');

                        $q->orWhere(function ($subQ) use ($enrolledCourseIds) {
                            $subQ->where('audience', 'course')
                                ->whereIn('course_id', $enrolledCourseIds);
                        });
                    }
                })
                ->with(['course'])
                ->orderBy('published_at', 'desc');

            $announcements = $query->paginate($perPage);

            return ApiResponse::success(
                'Announcements retrieved successfully',
                AnnouncementResource::collection($announcements)
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to retrieve announcements: ' . $e->getMessage(), 500);
        }
    }
}