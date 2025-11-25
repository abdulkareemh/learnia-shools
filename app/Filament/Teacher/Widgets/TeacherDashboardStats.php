<?php

namespace App\Filament\Teacher\Widgets;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Rating;
use App\Models\ExamAttempt;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class TeacherDashboardStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $teacherId = auth()->user()->teacher?->id;

        if (!$teacherId) {
            return [];
        }

        // Get teacher's course IDs
        $courseIds = Course::where('teacher_id', $teacherId)->pluck('id');

        // Total active enrollments
        $totalStudents = CourseEnrollment::whereIn('course_id', $courseIds)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->count();

        // New enrollments this month
        $newEnrollmentsThisMonth = CourseEnrollment::whereIn('course_id', $courseIds)
            ->where('status', 'active')
            ->whereMonth('enrolled_at', now()->month)
            ->whereYear('enrolled_at', now()->year)
            ->count();

        // Average rating across all courses
        $averageRating = Rating::whereIn('course_id', $courseIds)
            ->avg('stars');

        // Total exam attempts this month
        $examAttemptsThisMonth = ExamAttempt::whereHas('exam', function ($query) use ($courseIds) {
            $query->whereIn('course_id', $courseIds);
        })
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return [
            Stat::make('Total Students', $totalStudents)
                ->description('Active enrollments across all courses')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make('New Enrollments', $newEnrollmentsThisMonth)
                ->description('This month')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary'),

            Stat::make('Average Rating', $averageRating ? number_format($averageRating, 1) . '/5' : 'No ratings')
                ->description('Across all courses')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning'),

            Stat::make('Exam Attempts', $examAttemptsThisMonth)
                ->description('This month')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
        ];
    }
}