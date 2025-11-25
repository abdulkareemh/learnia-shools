<?php

namespace App\Filament\Teacher\Widgets;

use App\Models\Course;
use App\Models\ExamAttempt;
use App\Models\Student;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;

class TopPerformersWidget extends BaseWidget
{
    protected static ?int $sort = 6;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $teacherId = auth()->user()->teacher?->id;
        $courseIds = Course::where('teacher_id', $teacherId)->pluck('id');

        return $table
            ->heading('Top Performing Students')
            ->query(
                ExamAttempt::query()
                    ->select(
                        'exam_attempts.student_id',
                        DB::raw('AVG(exam_attempts.score) as avg_score'),
                        DB::raw('COUNT(exam_attempts.id) as total_attempts'),
                        DB::raw('SUM(CASE WHEN exam_attempts.is_submitted = 1 THEN 1 ELSE 0 END) as completed_attempts')
                    )
                    ->join('exams', 'exam_attempts.exam_id', '=', 'exams.id')
                    ->whereIn('exams.course_id', $courseIds)
                    ->where('exam_attempts.is_submitted', true)
                    ->groupBy('exam_attempts.student_id')
                    ->orderBy('avg_score', 'desc')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('student.user.name')
                    ->label('Student Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('student.user.phone')
                    ->label('Phone')
                    ->searchable(),

                Tables\Columns\TextColumn::make('avg_score')
                    ->label('Average Score')
                    ->formatStateUsing(fn ($state) => number_format($state, 1) . '%')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => $state >= 90 ? 'success' : ($state >= 70 ? 'warning' : 'danger')),

                Tables\Columns\TextColumn::make('completed_attempts')
                    ->label('Completed Exams')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('total_attempts')
                    ->label('Total Attempts')
                    ->sortable(),
            ])
            ->defaultSort('avg_score', 'desc');
    }
}
