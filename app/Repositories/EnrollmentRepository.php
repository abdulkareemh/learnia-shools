<?php

namespace App\Repositories;

use App\Models\CourseEnrollment;
use App\Models\Student;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class EnrollmentRepository extends BaseRepository
{
    public function __construct(CourseEnrollment $model)
    {
        parent::__construct($model);
    }

    /**
     * Get student's enrolled courses
     */
    public function getStudentEnrollments(int $studentId, array $filters = []): LengthAwarePaginator
    {
        return $this->query()
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->with(['course.teacher.user', 'course.studyYear'])
            ->orderByDesc('enrolled_at')
            ->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Check if student is enrolled in course
     */
    public function isStudentEnrolled(int $studentId, int $courseId): bool
    {
        return $this->query()
            ->where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->exists();
    }

    /**
     * Enroll student in course
     */
    public function enrollStudent(int $studentId, int $courseId): CourseEnrollment
    {
        // Check if already enrolled
        $existingEnrollment = $this->query()
            ->where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->first();

        if ($existingEnrollment) {
            // Reactivate if expired or cancelled
            if ($existingEnrollment->status !== 'active' || $existingEnrollment->expires_at <= now()) {
                $existingEnrollment->update([
                    'status' => 'active',
                    'enrolled_at' => now(),
                    'expires_at' => now()->addYear(),
                ]);
            }
            return $existingEnrollment;
        }

        return $this->create([
            'student_id' => $studentId,
            'course_id' => $courseId,
            'enrolled_at' => now(),
            'expires_at' => now()->addYear(),
            'status' => 'active',
        ]);
    }

    /**
     * Get course enrollment statistics
     */
    public function getCourseStats(int $courseId): array
    {
        $enrollments = $this->query()
            ->where('course_id', $courseId)
            ->where('status', 'active')
            ->get();

        return [
            'total_enrollments' => $enrollments->count(),
            'active_enrollments' => $enrollments->where('expires_at', '>', now())->count(),
            'recent_enrollments' => $enrollments->where('enrolled_at', '>=', now()->subDays(30))->count(),
        ];
    }
}