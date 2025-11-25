<?php

namespace App\Filament\Teacher\Resources\CourseResource\Pages;

use App\Filament\Teacher\Resources\CourseResource;
use Filament\Actions;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components as SchemaComponents;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class ViewCourse extends ViewRecord
{
    protected static string $resource = CourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                SchemaComponents\Section::make('Course Information')
                    ->schema([
                        InfolistComponents\TextEntry::make('title')
                            ->size(TextSize::Large),

                        InfolistComponents\TextEntry::make('description')
                            ->columnSpanFull(),

                        InfolistComponents\TextEntry::make('studyYear.name')
                            ->label('Study Year'),

                        InfolistComponents\TextEntry::make('yearly_price')
                            ->label('Price')
                            ->money('AED'),

                        InfolistComponents\IconEntry::make('is_published')
                            ->label('Published')
                            ->boolean(),

                        InfolistComponents\TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime(),
                    ])
                    ->columns(3),

                SchemaComponents\Section::make('Course Statistics')
                    ->schema([
                        InfolistComponents\TextEntry::make('enrollments_count')
                            ->label('Total Enrollments')
                            ->badge()
                            ->color('success'),

                        InfolistComponents\TextEntry::make('lessons_count')
                            ->label('Total Lessons')
                            ->badge()
                            ->color('info'),

                        InfolistComponents\TextEntry::make('exams_count')
                            ->label('Total Exams')
                            ->badge()
                            ->color('warning'),

                        InfolistComponents\TextEntry::make('ratings_avg_stars')
                            ->label('Average Rating')
                            ->badge()
                            ->color('primary')
                            ->formatStateUsing(fn ($state) => $state ? number_format($state, 1) . '/5' : 'No ratings'),
                    ])
                    ->columns(4),
            ]);
    }
}