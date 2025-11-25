<?php

namespace App\Filament\Widgets;

use App\Models\CourseEnrollment;
use App\Models\Rating;
use App\Models\Student;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentActivitiesWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                CourseEnrollment::query()
                    ->with(['student', 'course'])
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('student.name')
                    ->label('Student')
                    ->searchable(),

                Tables\Columns\TextColumn::make('course.title')
                    ->label('Course')
                    ->limit(30)
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'active',
                        'warning' => 'expired',
                        'danger' => 'cancelled',
                    ]),

                Tables\Columns\TextColumn::make('enrolled_at')
                    ->label('Enrolled')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->heading('Recent Enrollments');
    }
}
