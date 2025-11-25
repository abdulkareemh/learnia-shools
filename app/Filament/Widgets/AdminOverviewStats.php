<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminOverviewStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Students', Student::count())
                ->description('Active: ' . Student::where('is_active', true)->count())
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make('Total Teachers', Teacher::count())
                ->description('Approved: ' . Teacher::where('is_approved', true)->count())
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('info'),

            Stat::make('Total Courses', Course::count())
                ->description('Published courses')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('warning'),

            Stat::make('Total Enrollments', CourseEnrollment::count())
                ->description('Active: ' . CourseEnrollment::where('status', 'active')->count())
                ->descriptionIcon('heroicon-m-ticket')
                ->color('primary'),
        ];
    }
}
