<?php

namespace App\Filament\Teacher\Widgets;

use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamAttempt;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CoursePerformanceWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected function getStats(): array
    {
        $teacherId = auth()->user()->teacher?->id;

        if (!$teacherId) {
            return [];
        }

        $courseIds = Course::where('teacher_id', $teacherId)->pluck('id');

        // Total courses
        $totalCourses = Course::where('teacher_id', $teacherId)->count();

        // Published courses
        $publishedCourses = Course::where('teacher_id', $teacherId)
            ->where('is_published', true)
            ->count();

        // Total lessons
        $totalLessons = Course::where('teacher_id', $teacherId)
            ->withCount('lessons')
            ->get()
            ->sum('lessons_count');

        // Total exams
        $totalExams = Exam::whereIn('course_id', $courseIds)->count();

        // Average exam score
        $avgScore = ExamAttempt::whereHas('exam', function ($query) use ($courseIds) {
            $query->whereIn('course_id', $courseIds);
        })
            ->where('is_submitted', true)
            ->avg('score');

        // Completion rate
        $totalAttempts = ExamAttempt::whereHas('exam', function ($query) use ($courseIds) {
            $query->whereIn('course_id', $courseIds);
        })->count();

        $completedAttempts = ExamAttempt::whereHas('exam', function ($query) use ($courseIds) {
            $query->whereIn('course_id', $courseIds);
        })
            ->where('is_submitted', true)
            ->count();

        $completionRate = $totalAttempts > 0 ? round(($completedAttempts / $totalAttempts) * 100) : 0;

        return [
            Stat::make('Total Courses', $totalCourses)
                ->description("{$publishedCourses} published")
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),

            Stat::make('Total Lessons', $totalLessons)
                ->description('Across all courses')
                ->descriptionIcon('heroicon-m-play-circle')
                ->color('success'),

            Stat::make('Total Exams', $totalExams)
                ->description("{$totalAttempts} attempts")
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),

            Stat::make('Avg Exam Score', $avgScore ? number_format($avgScore, 1) . '%' : 'N/A')
                ->description('Student performance')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color($avgScore >= 70 ? 'success' : ($avgScore >= 50 ? 'warning' : 'danger')),

            Stat::make('Completion Rate', $completionRate . '%')
                ->description('Exam completion')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color($completionRate >= 70 ? 'success' : ($completionRate >= 50 ? 'warning' : 'danger')),
        ];
    }

    protected int | string | array $columnSpan = 'full';
}
