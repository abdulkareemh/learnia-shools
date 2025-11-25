<?php

namespace App\Filament\Teacher\Widgets;

use App\Models\Course;
use App\Models\CourseEnrollment;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TeacherCoursesChart extends ChartWidget
{
    protected ?string $heading = 'Enrollments by Course';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $teacherId = auth()->user()->teacher?->id;

        if (!$teacherId) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        // Get enrollment counts per course
        $data = Course::where('teacher_id', $teacherId)
            ->withCount(['enrollments' => function ($query) {
                $query->where('status', 'active')
                    ->where('expires_at', '>', now());
            }])
            ->orderBy('enrollments_count', 'desc')
            ->limit(10)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Active Enrollments',
                    'data' => $data->pluck('enrollments_count')->toArray(),
                    'backgroundColor' => [
                        'rgb(59, 130, 246)',
                        'rgb(34, 197, 94)',
                        'rgb(249, 115, 22)',
                        'rgb(168, 85, 247)',
                        'rgb(236, 72, 153)',
                        'rgb(14, 165, 233)',
                        'rgb(132, 204, 22)',
                        'rgb(251, 146, 60)',
                        'rgb(192, 132, 252)',
                        'rgb(244, 114, 182)',
                    ],
                ],
            ],
            'labels' => $data->pluck('title')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
