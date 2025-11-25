<?php

namespace App\Filament\Teacher\Resources;

use App\Filament\Teacher\Resources\ExamResource\Pages;
use App\Models\Course;
use App\Models\Exam;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ExamResource extends Resource
{
    protected static ?string $model = Exam::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'Exams';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Exam Information')
                    ->schema([
                        Forms\Components\Select::make('course_id')
                            ->label('Course')
                            ->options(function () {
                                $teacherId = auth()->user()->teacher?->id;
                                return Course::where('teacher_id', $teacherId)
                                    ->pluck('title', 'id');
                            })
                            ->required()
                            ->searchable()
                            ->reactive(),

                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter exam title'),

                        Forms\Components\TextInput::make('total_score')
                            ->label('Total Score')
                            ->numeric()
                            ->required()
                            ->default(100)
                            ->minValue(1),

                        Forms\Components\Toggle::make('is_published')
                            ->label('Published')
                            ->default(false)
                            ->helperText('Only published exams are visible to students'),
                    ])->columns(2),

                Components\Section::make('Questions')
                    ->schema([
                        Forms\Components\Repeater::make('questions')
                            ->relationship()
                            ->schema([
                                Forms\Components\TextInput::make('order')
                                    ->label('Question Number')
                                    ->numeric()
                                    ->required()
                                    ->default(function () use ($schema) {
                                        return \App\Models\Question::max('order') + 1;
                                    }),

                                Forms\Components\Select::make('type')
                                    ->options([
                                        'mcq' => 'Multiple Choice',
                                        'true_false' => 'True/False',
                                    ])
                                    ->required()
                                    ->reactive(),

                                Forms\Components\Textarea::make('question_text')
                                    ->label('Question')
                                    ->required()
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\KeyValue::make('options')
                                    ->label('Options (MCQ)')
                                    ->visible(fn ($get) => $get('type') === 'mcq')
                                    ->default([
                                        'a' => '',
                                        'b' => '',
                                        'c' => '',
                                        'd' => '',
                                    ])
                                    ->columnSpanFull(),

                                Forms\Components\Select::make('correct_answer')
                                    ->label('Correct Answer')
                                    ->options(function ($get) {
                                        if ($get('type') === 'true_false') {
                                            return [
                                                'true' => 'True',
                                                'false' => 'False',
                                            ];
                                        }
                                        return [
                                            'a' => 'A',
                                            'b' => 'B',
                                            'c' => 'C',
                                            'd' => 'D',
                                        ];
                                    })
                                    ->required(),

                                Forms\Components\TextInput::make('marks')
                                    ->label('Marks')
                                    ->numeric()
                                    ->required()
                                    ->default(1)
                                    ->minValue(1),
                            ])
                            ->columns(2)
                            ->collapsed()
                            ->itemLabel(fn (array $state): ?string =>
                                isset($state['order']) && isset($state['question_text'])
                                    ? "Q{$state['order']}: " . \Illuminate\Support\Str::limit($state['question_text'], 50)
                                    : null
                            )
                            ->addActionLabel('Add Question')
                            ->reorderable()
                            ->collapsible(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('course.title')
                    ->label('Course')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('questions_count')
                    ->label('Questions')
                    ->counts('questions')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('attempts_count')
                    ->label('Attempts')
                    ->counts('attempts')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('total_score')
                    ->label('Total Score')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('course_id')
                    ->label('Course')
                    ->options(function () {
                        $teacherId = auth()->user()->teacher?->id;
                        return Course::where('teacher_id', $teacherId)
                            ->pluck('title', 'id');
                    }),

                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Published Status'),
            ])
            ->actions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExams::route('/'),
            'create' => Pages\CreateExam::route('/create'),
            'view' => Pages\ViewExam::route('/{record}'),
            'edit' => Pages\EditExam::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('course', function (Builder $query) {
                $teacherId = auth()->user()->teacher?->id;
                $query->where('teacher_id', $teacherId);
            })
            ->withCount(['questions', 'attempts'])
            ->with(['course']);
    }
}
