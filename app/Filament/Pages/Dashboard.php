<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\AdminOverviewStats::class,
            \App\Filament\Widgets\UserGrowthChart::class,
            \App\Filament\Widgets\CoursePerformanceChart::class,
            \App\Filament\Widgets\RecentActivitiesWidget::class,
        ];
    }
}
