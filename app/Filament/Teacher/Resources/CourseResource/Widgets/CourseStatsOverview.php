<?php

namespace App\Filament\Teacher\Resources\CourseResource\Widgets;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Lesson;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CourseStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $teacherId = auth()->user()->teacher?->id;

        if (!$teacherId) {
            return [];
        }

        $totalCourses = Course::where('teacher_id', $teacherId)->count();
        $publishedCourses = Course::where('teacher_id', $teacherId)
            ->where('is_published', true)
            ->count();

        $totalEnrollments = CourseEnrollment::whereHas('course', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->where('status', 'active')->count();

        $totalLessons = Lesson::whereHas('course', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->count();

        return [
            Stat::make('Total Courses', $totalCourses)
                ->description('Courses created')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),

            Stat::make('Published Courses', $publishedCourses)
                ->description('Live courses')
                ->descriptionIcon('heroicon-m-eye')
                ->color('success'),

            Stat::make('Total Students', $totalEnrollments)
                ->description('Active enrollments')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Total Lessons', $totalLessons)
                ->description('Content created')
                ->descriptionIcon('heroicon-m-play-circle')
                ->color('warning'),
        ];
    }
}