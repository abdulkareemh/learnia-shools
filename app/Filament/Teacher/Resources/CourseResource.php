<?php

namespace App\Filament\Teacher\Resources;

use App\Filament\Teacher\Resources\CourseResource\Pages;
use App\Models\Course;
use App\Models\StudyYear;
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
use Illuminate\Support\Str;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;


    protected static ?string $navigationLabel = 'My Courses';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Course Information')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $context, $state, Forms\Set $set) =>
                                $context === 'create' ? $set('slug', Str::slug($state)) : null
                            ),

                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(Course::class, 'slug', ignoreRecord: true),

                        Forms\Components\Select::make('study_year_id')
                            ->label('Study Year')
                            ->options(StudyYear::all()->pluck('name', 'id'))
                            ->required()
                            ->searchable(),

                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->maxLength(1000)
                            ->rows(4),

                        Forms\Components\TextInput::make('yearly_price')
                            ->label('Yearly Price (AED)')
                            ->numeric()
                            ->default(0)
                            ->prefix('AED'),

                        Forms\Components\Toggle::make('is_published')
                            ->label('Published')
                            ->default(false)
                            ->helperText('Only published courses are visible to students'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('studyYear.name')
                    ->label('Study Year')
                    ->sortable(),

                Tables\Columns\TextColumn::make('enrollments_count')
                    ->label('Students Enrolled')
                    ->counts('enrollments')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('lessons_count')
                    ->label('Lessons')
                    ->counts('lessons')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('exams_count')
                    ->label('Exams')
                    ->counts('exams')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean(),

                Tables\Columns\TextColumn::make('yearly_price')
                    ->label('Price (AED)')
                    ->money('AED')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('study_year_id')
                    ->label('Study Year')
                    ->options(StudyYear::all()->pluck('name', 'id')),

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
            ->modifyQueryUsing(function (Builder $query) {
                // Only show courses belonging to the authenticated teacher
                $teacher = auth()->user()->teacher;
                if ($teacher) {
                    $query->where('teacher_id', $teacher->id);
                }
            });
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
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'view' => Pages\ViewCourse::route('/{record}'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount(['enrollments', 'lessons', 'exams'])
            ->with(['studyYear']);
    }
}