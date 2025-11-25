<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\GetCoursesRequest;
use App\Http\Requests\SearchCoursesRequest;
use App\Http\Resources\CourseResource;
use App\Http\Resources\CourseDetailResource;
use App\Services\CourseService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class CourseController extends Controller
{
    protected CourseService $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    /**
     * GET /api/courses
     * Get all published courses with optional filters
     */
    public function index(GetCoursesRequest $request): JsonResponse
    {
        try {
            $filters = $request->getFilters();
            $courses = $this->courseService->getPublishedCourses($filters);

            return ApiResponse::success(
                'Courses retrieved successfully',
                CourseResource::collection($courses)
            );
        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to retrieve courses: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /api/courses/{id}
     * Get specific course by ID with detailed information
     */
    public function show(int $id): JsonResponse
    {
        try {
            $course = $this->courseService->getCourseDetails($id);

            return ApiResponse::success(
                'Course details retrieved successfully',
                new CourseDetailResource($course)
            );
        } catch (\Exception $e) {
            return ApiResponse::fail($e->getMessage(), 404);
        }
    }

    /**
     * GET /api/courses/search
     * Search courses with search term and filters
     */
    public function search(SearchCoursesRequest $request): JsonResponse
    {
        try {
            $filters = $request->getFilters();
            $results = $this->courseService->searchCourses($filters);

            return ApiResponse::success(
                'Search completed successfully',
                CourseResource::collection($results)
            );
        } catch (\Exception $e) {
            return ApiResponse::fail('Search failed: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /api/courses/featured
     * Get featured courses
     */
    public function featured(): JsonResponse
    {
        try {
            $courses = $this->courseService->getFeaturedCourses();

            return ApiResponse::success(
                'Featured courses retrieved successfully',
                CourseResource::collection($courses)
            );
        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to retrieve featured courses: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /api/study-years/{studyYearId}/courses
     * Get courses by study year
     */
    public function byStudyYear(int $studyYearId, GetCoursesRequest $request): JsonResponse
    {
        try {
            $filters = $request->getFilters();
            $courses = $this->courseService->getCoursesByStudyYear($studyYearId, $filters);

            return ApiResponse::success(
                'Courses retrieved successfully',
                CourseResource::collection($courses)
            );
        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to retrieve courses: ' . $e->getMessage(), 500);
        }
    }
}