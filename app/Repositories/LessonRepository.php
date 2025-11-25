<?php

namespace App\Repositories;

use App\Models\Lesson;
use App\Models\LessonAsset;
use Illuminate\Database\Eloquent\Collection;

class LessonRepository extends BaseRepository
{
    public function __construct(Lesson $model)
    {
        parent::__construct($model);
    }

    /**
     * Get course lessons ordered by sequence
     */
    public function getCourseLessons(int $courseId): Collection
    {
        return $this->query()
            ->where('course_id', $courseId)
            ->with(['video', 'assets'])
            ->orderBy('order')
            ->get();
    }

    /**
     * Get lesson with all relationships
     */
    public function findWithDetails(int $id): ?Lesson
    {
        return $this->query()
            ->with(['video', 'assets', 'course.enrollments'])
            ->find($id);
    }

    /**
     * Get unlocked lessons for student
     */
    public function getUnlockedLessons(int $courseId, int $studentId): Collection
    {
        return $this->query()
            ->where('course_id', $courseId)
            ->where(function ($query) use ($studentId, $courseId) {
                $query->where('is_free_preview', true)
                    ->orWhereHas('course.enrollments', function ($enrollmentQuery) use ($studentId) {
                        $enrollmentQuery->where('student_id', $studentId)
                            ->where('status', 'active')
                            ->where('expires_at', '>', now());
                    });
            })
            ->with(['video', 'assets'])
            ->orderBy('order')
            ->get();
    }

    /**
     * Get lesson asset by ID
     */
    public function findAsset(int $assetId): ?LessonAsset
    {
        return LessonAsset::with('lesson.course')->find($assetId);
    }

    /**
     * Get next lesson in sequence
     */
    public function getNextLesson(int $courseId, int $currentOrder): ?Lesson
    {
        return $this->query()
            ->where('course_id', $courseId)
            ->where('order', '>', $currentOrder)
            ->orderBy('order')
            ->first();
    }

    /**
     * Get previous lesson in sequence
     */
    public function getPreviousLesson(int $courseId, int $currentOrder): ?Lesson
    {
        return $this->query()
            ->where('course_id', $courseId)
            ->where('order', '<', $currentOrder)
            ->orderByDesc('order')
            ->first();
    }
}