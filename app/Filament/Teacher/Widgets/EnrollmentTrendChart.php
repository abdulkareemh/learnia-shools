<?php

namespace App\Filament\Teacher\Widgets;

use App\Models\Course;
use App\Models\CourseEnrollment;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class EnrollmentTrendChart extends ChartWidget
{
    protected ?string $heading = 'Enrollment Trend (Last 6 Months)';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $teacherId = auth()->user()->teacher?->id;

        if (!$teacherId) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $courseIds = Course::where('teacher_id', $teacherId)->pluck('id');

        // Get enrollments for last 6 months
        $enrollmentsByMonth = CourseEnrollment::whereIn('course_id', $courseIds)
            ->where('enrolled_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('DATE_FORMAT(enrolled_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Generate last 6 months labels
        $months = [];
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $months[] = now()->subMonths($i)->format('M Y');

            $enrollment = $enrollmentsByMonth->firstWhere('month', $month);
            $data[] = $enrollment ? $enrollment->count : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'New Enrollments',
                    'data' => $data,
                    'borderColor' => 'rgb(59, 130, 246)',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
