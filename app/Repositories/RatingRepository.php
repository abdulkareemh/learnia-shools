<?php

namespace App\Repositories;

use App\Models\Rating;
use Illuminate\Pagination\LengthAwarePaginator;

class RatingRepository extends BaseRepository
{
    public function __construct(Rating $model)
    {
        parent::__construct($model);
    }

    /**
     * Get course ratings
     */
    public function getCourseRatings(int $courseId, array $filters = []): LengthAwarePaginator
    {
        return $this->query()
            ->where('course_id', $courseId)
            ->with(['student.user'])
            ->orderByDesc('created_at')
            ->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Create or update rating
     */
    public function createOrUpdateRating(int $studentId, int $courseId, array $data): Rating
    {
        return $this->query()->updateOrCreate(
            [
                'student_id' => $studentId,
                'course_id' => $courseId,
            ],
            [
                'stars' => $data['stars'],
                'comment' => $data['comment'] ?? null,
            ]
        );
    }

    /**
     * Check if student can rate course
     */
    public function canStudentRate(int $studentId, int $courseId): bool
    {
        // Check if student is enrolled
        return \App\Models\CourseEnrollment::where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->where('status', 'active')
            ->exists();
    }

    /**
     * Get course rating statistics
     */
    public function getCourseRatingStats(int $courseId): array
    {
        $ratings = $this->query()
            ->where('course_id', $courseId)
            ->get();

        $totalRatings = $ratings->count();
        $averageRating = $totalRatings > 0 ? $ratings->avg('stars') : 0;

        $ratingBreakdown = [];
        for ($i = 1; $i <= 5; $i++) {
            $ratingBreakdown[$i] = $ratings->where('stars', $i)->count();
        }

        return [
            'total_ratings' => $totalRatings,
            'average_rating' => round($averageRating, 1),
            'rating_breakdown' => $ratingBreakdown,
        ];
    }

    /**
     * Get student's rating for course
     */
    public function getStudentRating(int $studentId, int $courseId): ?Rating
    {
        return $this->query()
            ->where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->first();
    }
}