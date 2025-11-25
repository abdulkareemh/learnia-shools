<?php

namespace App\Repositories;

use App\Models\Announcement;
use Illuminate\Pagination\LengthAwarePaginator;

class AnnouncementRepository extends BaseRepository
{
    public function __construct(Announcement $model)
    {
        parent::__construct($model);
    }

    /**
     * Get published announcements
     */
    public function getPublishedAnnouncements(array $filters = []): LengthAwarePaginator
    {
        $query = $this->query()
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with(['course.teacher.user'])
            ->orderByDesc('published_at');

        // Filter by course if provided
        if (!empty($filters['course_id'])) {
            $query->where('course_id', $filters['course_id']);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get course announcements
     */
    public function getCourseAnnouncements(int $courseId, int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        return $this->query()
            ->where('course_id', $courseId)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent announcements for student's enrolled courses
     */
    public function getStudentAnnouncements(int $studentId, array $filters = []): LengthAwarePaginator
    {
        return $this->query()
            ->whereHas('course.enrollments', function ($query) use ($studentId) {
                $query->where('student_id', $studentId)
                    ->where('status', 'active')
                    ->where('expires_at', '>', now());
            })
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with(['course.teacher.user'])
            ->orderByDesc('published_at')
            ->paginate($filters['per_page'] ?? 15);
    }
}