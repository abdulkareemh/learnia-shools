<?php

namespace App\Filament\Teacher\Widgets;

use App\Models\Course;
use App\Models\Rating;
use Filament\Widgets\ChartWidget;

class RatingDistributionChart extends ChartWidget
{
    protected ?string $heading = 'Course Ratings Distribution';
    protected static ?int $sort = 7;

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

        // Count ratings by star value
        $ratingCounts = Rating::whereIn('course_id', $courseIds)
            ->selectRaw('stars, COUNT(*) as count')
            ->groupBy('stars')
            ->orderBy('stars')
            ->pluck('count', 'stars')
            ->toArray();

        // Prepare data for all 5 star levels
        $data = [];
        $labels = [];
        for ($i = 1; $i <= 5; $i++) {
            $labels[] = $i . ' Star' . ($i > 1 ? 's' : '');
            $data[] = $ratingCounts[$i] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Number of Ratings',
                    'data' => $data,
                    'backgroundColor' => [
                        'rgb(239, 68, 68)',   // 1 star - red
                        'rgb(249, 115, 22)',  // 2 stars - orange
                        'rgb(234, 179, 8)',   // 3 stars - yellow
                        'rgb(132, 204, 22)',  // 4 stars - lime
                        'rgb(34, 197, 94)',   // 5 stars - green
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
