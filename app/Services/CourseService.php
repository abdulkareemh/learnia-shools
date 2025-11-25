<?php

namespace App\Services;

use App\Models\Course;
use App\Repositories\CourseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CourseService extends BaseService
{
    protected CourseRepository $courseRepository;

    public function __construct(CourseRepository $courseRepository)
    {
        parent::__construct($courseRepository);
        $this->courseRepository = $courseRepository;
    }

    /**
     * Get published courses with filters
     */
    public function getPublishedCourses(array $filters = []): LengthAwarePaginator
    {
        return $this->courseRepository->getPublished($filters);
    }

    /**
     * Search courses
     */
    public function searchCourses(array $filters): LengthAwarePaginator
    {
        $searchTerm = $filters['query'] ?? '';

        if (empty(trim($searchTerm))) {
            return new \Illuminate\Pagination\LengthAwarePaginator(
                collect(),
                0,
                $filters['per_page'] ?? 15,
                1,
                ['path' => request()->url(), 'pageName' => 'page']
            );
        }

        unset($filters['query']);
        return $this->courseRepository->searchCourses($searchTerm, $filters);
    }

    /**
     * Get course details with all relationships
     */
    public function getCourseDetails(int $id): Course
    {
        $course = $this->courseRepository->findWithDetails($id);

        if (!$course) {
            throw new \Exception('Course not found');
        }

        if (!$course->is_published) {
            throw new \Exception('Course is not published');
        }

        return $course;
    }

    /**
     * Get featured courses
     */
    public function getFeaturedCourses(int $limit = 6): Collection
    {
        return $this->courseRepository->getFeatured($limit);
    }

    /**
     * Get courses by study year
     */
    public function getCoursesByStudyYear(int $studyYearId, array $filters = []): LengthAwarePaginator
    {
        return $this->courseRepository->getByStudyYear($studyYearId, $filters);
    }

    /**
     * Create new course
     */
    public function createCourse(array $data): Course
    {
        $validatedData = $this->validateCourseData($data);
        return $this->courseRepository->create($validatedData);
    }

    /**
     * Update course
     */
    public function updateCourse(int $id, array $data): Course
    {
        $course = $this->getCourseById($id);
        $validatedData = $this->validateCourseData($data, $course);

        $this->courseRepository->update($id, $validatedData);
        return $this->courseRepository->findWithDetails($id);
    }

    /**
     * Get course by ID (for internal use)
     */
    private function getCourseById(int $id): Course
    {
        $course = $this->courseRepository->find($id);

        if (!$course) {
            throw new \Exception('Course not found');
        }

        return $course;
    }

    /**
     * Validate course data
     */
    protected function validateCourseData(array $data, ?Course $course = null): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:courses,slug' . ($course ? ','.$course->id : ''),
            'description' => 'required|string',
            'teacher_id' => 'required|exists:teachers,id',
            'study_year_id' => 'required|exists:study_years,id',
            'yearly_price' => 'required|numeric|min:0',
            'is_published' => 'boolean',
            'intro_video_id' => 'nullable|exists:videos,id',
        ];

        $validator = validator($data, $rules);

        if ($validator->fails()) {
            throw new \InvalidArgumentException('Validation failed: ' . $validator->errors()->first());
        }

        return $data;
    }
}