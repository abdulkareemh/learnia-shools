<?php

namespace App\Services;

use App\Models\CourseEnrollment;
use App\Repositories\EnrollmentRepository;
use App\Repositories\CourseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class EnrollmentService extends BaseService
{
    protected EnrollmentRepository $enrollmentRepository;
    protected CourseRepository $courseRepository;

    public function __construct(
        EnrollmentRepository $enrollmentRepository,
        CourseRepository $courseRepository
    ) {
        parent::__construct($enrollmentRepository);
        $this->enrollmentRepository = $enrollmentRepository;
        $this->courseRepository = $courseRepository;
    }

    /**
     * Get student's enrolled courses
     */
    public function getStudentCourses(int $studentId, array $filters = []): LengthAwarePaginator
    {
        return $this->enrollmentRepository->getStudentEnrollments($studentId, $filters);
    }

    /**
     * Enroll student in course
     */
    public function enrollStudent(int $studentId, int $courseId): CourseEnrollment
    {
        // Validate course exists and is published
        $course = $this->courseRepository->find($courseId);
        if (!$course) {
            throw new \Exception('Course not found');
        }

        if (!$course->is_published) {
            throw new \Exception('Course is not available for enrollment');
        }

        // Check if already enrolled
        if ($this->enrollmentRepository->isStudentEnrolled($studentId, $courseId)) {
            throw new \Exception('Student is already enrolled in this course');
        }

        // Create enrollment
        return $this->enrollmentRepository->enrollStudent($studentId, $courseId);
    }

    /**
     * Check if student is enrolled in course
     */
    public function isStudentEnrolled(int $studentId, int $courseId): bool
    {
        return $this->enrollmentRepository->isStudentEnrolled($studentId, $courseId);
    }

    /**
     * Get course enrollment statistics
     */
    public function getCourseEnrollmentStats(int $courseId): array
    {
        return $this->enrollmentRepository->getCourseStats($courseId);
    }

    /**
     * Validate student enrollment for course access
     */
    public function validateCourseAccess(int $studentId, int $courseId): bool
    {
        return $this->enrollmentRepository->isStudentEnrolled($studentId, $courseId);
    }
}