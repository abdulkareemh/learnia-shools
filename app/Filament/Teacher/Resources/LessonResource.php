<?php

namespace App\Filament\Teacher\Resources;

use App\Filament\Teacher\Resources\LessonResource\Pages;
use App\Models\Lesson;
use App\Models\Course;
use App\Models\Video;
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

class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPlayCircle;


    protected static ?string $navigationLabel = 'Lessons';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Lesson Information')
                    ->schema([
                        Forms\Components\Select::make('course_id')
                            ->label('Course')
                            ->options(function () {
                                $teacherId = auth()->user()->teacher?->id;
                                return Course::where('teacher_id', $teacherId)
                                    ->pluck('title', 'id');
                            })
                            ->required()
                            ->searchable(),

                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Textarea::make('description')
                            ->maxLength(1000)
                            ->rows(3),

                        Forms\Components\TextInput::make('order')
                            ->label('Lesson Order')
                            ->numeric()
                            ->required()
                            ->default(function () {
                                return Lesson::max('order') + 1;
                            }),

                        Forms\Components\Select::make('video_id')
                            ->label('Video')
                            ->options(Video::pluck('title', 'id'))
                            ->searchable()
                            ->preload(),

                        Forms\Components\Toggle::make('is_free_preview')
                            ->label('Free Preview')
                            ->helperText('Allow non-enrolled students to view this lesson'),
                    ])->columns(2),

                Components\Section::make('Lesson Assets')
                    ->schema([
                        Forms\Components\Repeater::make('assets')
                            ->relationship()
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\Select::make('type')
                                    ->options([
                                        'pdf' => 'PDF Document',
                                        'doc' => 'Word Document',
                                        'ppt' => 'PowerPoint',
                                        'other' => 'Other',
                                    ])
                                    ->required(),

                                Forms\Components\FileUpload::make('file_path')
                                    ->label('Upload File')
                                    ->required()
                                    ->maxSize(10240) // 10MB
                                    ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                    ->directory('lesson-assets')
                                    ->visibility('private')
                                    ->downloadable()
                                    ->previewable(false),

                                Forms\Components\TextInput::make('file_size')
                                    ->label('File Size (bytes)')
                                    ->numeric()
                                    ->helperText('Auto-calculated on upload')
                                    ->disabled(),
                            ])
                            ->columns(2)
                            ->collapsed()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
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

                Tables\Columns\TextColumn::make('order')
                    ->label('Order')
                    ->sortable(),

                Tables\Columns\TextColumn::make('video.title')
                    ->label('Video')
                    ->placeholder('No video'),

                Tables\Columns\IconColumn::make('is_free_preview')
                    ->label('Free Preview')
                    ->boolean(),

                Tables\Columns\TextColumn::make('assets_count')
                    ->label('Assets')
                    ->counts('assets')
                    ->badge()
                    ->color('info'),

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

                Tables\Filters\TernaryFilter::make('is_free_preview')
                    ->label('Free Preview'),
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
            ->defaultSort('course_id', 'asc')
            ->defaultSort('order', 'asc');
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
            'index' => Pages\ListLessons::route('/'),
            'create' => Pages\CreateLesson::route('/create'),
            'view' => Pages\ViewLesson::route('/{record}'),
            'edit' => Pages\EditLesson::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('course', function (Builder $query) {
                $teacherId = auth()->user()->teacher?->id;
                $query->where('teacher_id', $teacherId);
            })
            ->withCount('assets')
            ->with(['course', 'video']);
    }
}