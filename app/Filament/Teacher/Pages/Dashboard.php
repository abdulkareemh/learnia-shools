<?php

namespace App\Filament\Teacher\Pages;

use App\Filament\Teacher\Widgets\TeacherDashboardStats;
use App\Filament\Teacher\Widgets\CoursePerformanceWidget;
use App\Filament\Teacher\Widgets\TeacherCoursesChart;
use App\Filament\Teacher\Widgets\EnrollmentTrendChart;
use App\Filament\Teacher\Widgets\RecentActivityWidget;
use App\Filament\Teacher\Widgets\TopPerformersWidget;
use App\Filament\Teacher\Widgets\RatingDistributionChart;
use Filament\Pages\Dashboard as BaseDashboard;
class Dashboard extends BaseDashboard
{
    // protected static ?string $navigationIcon = 'heroicon-o-home';

    public function getWidgets(): array
    {
        return [
            TeacherDashboardStats::class,
            CoursePerformanceWidget::class,
            TeacherCoursesChart::class,
            EnrollmentTrendChart::class,
            RatingDistributionChart::class,
            RecentActivityWidget::class,
            TopPerformersWidget::class,
        ];
    }

    public function getColumns(): int | array
    {
        return [
            'default' => 1,
            'sm' => 2,
            'md' => 3,
            'lg' => 4,
            'xl' => 4,
            '2xl' => 4,
        ];
    }
}
