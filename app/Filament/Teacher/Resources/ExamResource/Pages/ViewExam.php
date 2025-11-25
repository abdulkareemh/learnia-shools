<?php

namespace App\Filament\Teacher\Resources\ExamResource\Pages;

use App\Filament\Teacher\Resources\ExamResource;
use Filament\Actions;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components as SchemaComponents;
use Filament\Schemas\Schema;

class ViewExam extends ViewRecord
{
    protected static string $resource = ExamResource::class;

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
                SchemaComponents\Section::make('Exam Information')
                    ->schema([
                        InfolistComponents\TextEntry::make('course.title')
                            ->label('Course'),

                        InfolistComponents\TextEntry::make('title')
                            ->label('Exam Title'),

                        InfolistComponents\TextEntry::make('total_score')
                            ->label('Total Score'),

                        InfolistComponents\IconEntry::make('is_published')
                            ->label('Published')
                            ->boolean(),

                        InfolistComponents\TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime(),
                    ])
                    ->columns(3),

                SchemaComponents\Section::make('Statistics')
                    ->schema([
                        InfolistComponents\TextEntry::make('questions_count')
                            ->label('Total Questions')
                            ->badge()
                            ->color('info'),

                        InfolistComponents\TextEntry::make('attempts_count')
                            ->label('Total Attempts')
                            ->badge()
                            ->color('warning'),
                    ])
                    ->columns(2),

                SchemaComponents\Section::make('Questions')
                    ->schema([
                        InfolistComponents\RepeatableEntry::make('questions')
                            ->schema([
                                InfolistComponents\TextEntry::make('order')
                                    ->label('Q#'),

                                InfolistComponents\TextEntry::make('type')
                                    ->badge()
                                    ->formatStateUsing(fn (string $state): string => match ($state) {
                                        'mcq' => 'Multiple Choice',
                                        'true_false' => 'True/False',
                                        default => $state,
                                    }),

                                InfolistComponents\TextEntry::make('question_text')
                                    ->label('Question')
                                    ->columnSpanFull(),

                                InfolistComponents\TextEntry::make('correct_answer')
                                    ->label('Answer')
                                    ->badge()
                                    ->color('success'),

                                InfolistComponents\TextEntry::make('marks')
                                    ->label('Marks')
                                    ->badge(),
                            ])
                            ->columns(3),
                    ]),
            ]);
    }
}
