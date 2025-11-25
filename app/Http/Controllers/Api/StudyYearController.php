<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudyYearResource;
use App\Services\StudyYearService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class StudyYearController extends Controller
{
    protected StudyYearService $studyYearService;

    public function __construct(StudyYearService $studyYearService)
    {
        $this->studyYearService = $studyYearService;
    }

    /**
     * GET /api/study-years
     * Get all active study years
     */
    public function index(): JsonResponse
    {
        try {
            $studyYears = $this->studyYearService->getActiveStudyYears();

            return ApiResponse::success(
                'Study years retrieved successfully',
                StudyYearResource::collection($studyYears)
            );
        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to retrieve study years: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /api/study-years/{id}
     * Get specific study year by ID
     */
    public function show(int $id): JsonResponse
    {
        try {
            $studyYear = $this->studyYearService->getStudyYearById($id);

            return ApiResponse::success(
                'Study year retrieved successfully',
                new StudyYearResource($studyYear)
            );
        } catch (\Exception $e) {
            return ApiResponse::fail($e->getMessage(), 404);
        }
    }
}