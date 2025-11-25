<?php

namespace App\Repositories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CourseRepository extends BaseRepository
{
    public function __construct(Course $model)
    {
        parent::__construct($model);
    }

    /**
     * Get published courses with relationships
     */
    public function getPublished(array $filters = []): LengthAwarePaginator
    {
        return $this->query()
            ->where('is_published', true)
            ->with(['studyYear', 'teacher', 'ratings'])
            ->withCount(['enrollments', 'ratings'])
            ->withAvg('ratings', 'stars')
            ->applyFilters($filters)
            ->applySorting($filters)
            ->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Find course with detailed relationships
     */
    public function findWithDetails(int $id): ?Course
    {
        return $this->query()
            ->with([
                'studyYear',
                'teacher',
                'lessons' => function ($query) {
                    $query->orderBy('order');
                },
                'ratings' => function ($query) {
                    $query->latest()->limit(10);
                },
                'announcements' => function ($query) {
                    $query->latest()->limit(5);
                },
                'introVideo'
            ])
            ->withCount(['enrollments', 'ratings'])
            ->withAvg('ratings', 'stars')
            ->find($id);
    }

    /**
     * Search courses by title and description
     */
    public function searchCourses(string $searchTerm, array $filters = []): LengthAwarePaginator
    {
        $query = $this->query()->where('is_published', true);

        if (!empty(trim($searchTerm))) {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%")
                  ->orWhereHas('teacher', function ($teacherQuery) use ($searchTerm) {
                      $teacherQuery->where('name', 'like', "%{$searchTerm}%");
                  })
                  ->orWhereHas('studyYear', function ($yearQuery) use ($searchTerm) {
                      $yearQuery->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }

        if (!empty($filters)) {
            $query->applyFilters($filters);
        }

        return $query->with(['studyYear', 'teacher', 'ratings'])
            ->withCount(['enrollments', 'ratings'])
            ->withAvg('ratings', 'stars')
            ->applySorting($filters)
            ->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get featured courses
     */
    public function getFeatured(int $limit = 6): Collection
    {
        return $this->query()
            ->where('is_published', true)
            ->with(['studyYear', 'teacher', 'ratings'])
            ->withCount(['enrollments', 'ratings'])
            ->withAvg('ratings', 'stars')
            ->orderByDesc('enrollments_count')
            ->limit($limit)
            ->get();
    }

    /**
     * Get courses by study year
     */
    public function getByStudyYear(int $studyYearId, array $filters = []): LengthAwarePaginator
    {
        return $this->query()
            ->where('is_published', true)
            ->where('study_year_id', $studyYearId)
            ->with(['studyYear', 'teacher', 'ratings'])
            ->withCount(['enrollments', 'ratings'])
            ->withAvg('ratings', 'stars')
            ->applyFilters($filters)
            ->applySorting($filters)
            ->paginate($filters['per_page'] ?? 15);
    }
}