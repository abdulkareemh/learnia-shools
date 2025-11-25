<?php

namespace App\Filament\Resources\Ratings\Pages;

use App\Filament\Resources\Ratings\RatingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListRatings extends ListRecords
{
    protected static string $resource = RatingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export')
                ->label('Export to CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(function () {
                    return response()->streamDownload(function () {
                        $ratings = \App\Models\Rating::with(['course', 'student'])->latest()->get();

                        $csv = fopen('php://output', 'w');

                        // Headers
                        fputcsv($csv, [
                            'ID',
                            'Course',
                            'Student',
                            'Rating (Stars)',
                            'Comment',
                            'Visible',
                            'Submitted At',
                        ]);

                        // Data
                        foreach ($ratings as $rating) {
                            fputcsv($csv, [
                                $rating->id,
                                $rating->course?->title ?? 'N/A',
                                $rating->student?->name ?? 'N/A',
                                $rating->stars,
                                $rating->comment,
                                $rating->is_visible ? 'Yes' : 'No',
                                $rating->created_at->format('Y-m-d H:i:s'),
                            ]);
                        }

                        fclose($csv);
                    }, 'course-ratings-' . now()->format('Y-m-d-His') . '.csv');
                }),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Ratings')
                ->badge(fn () => \App\Models\Rating::count()),

            'visible' => Tab::make('Visible')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_visible', true))
                ->badge(fn () => \App\Models\Rating::where('is_visible', true)->count())
                ->badgeColor('success'),

            'hidden' => Tab::make('Hidden')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_visible', false))
                ->badge(fn () => \App\Models\Rating::where('is_visible', false)->count())
                ->badgeColor('warning'),

            'needs_moderation' => Tab::make('Needs Moderation')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_visible', false))
                ->badge(fn () => \App\Models\Rating::where('is_visible', false)->count())
                ->badgeColor('danger'),

            'high_rated' => Tab::make('5 Stars')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('stars', 5))
                ->badge(fn () => \App\Models\Rating::where('stars', 5)->count())
                ->badgeColor('success'),

            'low_rated' => Tab::make('1-2 Stars')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('stars', [1, 2]))
                ->badge(fn () => \App\Models\Rating::whereIn('stars', [1, 2])->count())
                ->badgeColor('danger'),
        ];
    }
}
