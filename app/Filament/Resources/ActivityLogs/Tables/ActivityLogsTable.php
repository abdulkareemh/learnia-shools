<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use Filament\Actions;
use Filament\Tables;
use Filament\Tables\Table;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('loggable_type')
                    ->label('User Type')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'App\\Models\\Student' => 'Student',
                        'App\\Models\\Teacher' => 'Teacher',
                        'App\\Models\\User' => 'Admin',
                        default => str_replace('App\\Models\\', '', $state),
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'App\\Models\\Student' => 'info',
                        'App\\Models\\Teacher' => 'success',
                        'App\\Models\\User' => 'warning',
                        default => 'gray',
                    })
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('user_name')
                    ->label('User')
                    ->getStateUsing(function ($record) {
                        if ($record->loggable instanceof \App\Models\Student) {
                            return $record->loggable->name ?? 'Unknown';
                        }
                        if ($record->loggable instanceof \App\Models\Teacher) {
                            return $record->loggable->user->name ?? 'Unknown';
                        }
                        if ($record->loggable instanceof \App\Models\User) {
                            return $record->loggable->name ?? 'Unknown';
                        }
                        return 'Unknown User';
                    })
                    ->searchable()
                    ->sortable(query: function ($query, $direction) {
                        return $query; // Custom sorting can be implemented if needed
                    }),

                Tables\Columns\TextColumn::make('action')
                    ->label('Action')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'login', 'register' => 'success',
                        'logout' => 'info',
                        'course_enroll' => 'primary',
                        'exam_submit' => 'warning',
                        'rating_submit' => 'secondary',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->description)
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->copyable()
                    ->copyMessage('IP copied!')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('user_agent')
                    ->label('User Agent')
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->user_agent)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date & Time')
                    ->dateTime('M d, Y H:i:s')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('loggable_type')
                    ->label('User Type')
                    ->options([
                        'App\\Models\\Student' => 'Student',
                        'App\\Models\\Teacher' => 'Teacher',
                        'App\\Models\\User' => 'Admin',
                    ]),

                Tables\Filters\SelectFilter::make('action')
                    ->options([
                        'login' => 'Login',
                        'logout' => 'Logout',
                        'register' => 'Register',
                        'course_enroll' => 'Course Enrollment',
                        'exam_submit' => 'Exam Submission',
                        'rating_submit' => 'Rating Submission',
                    ])
                    ->multiple(),

                Tables\Filters\Filter::make('created_at')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('created_from')
                            ->label('From Date'),
                        \Filament\Forms\Components\DatePicker::make('created_until')
                            ->label('Until Date'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn ($query, $date) => $query->whereDate('created_at', '>=', $date)
                            )
                            ->when(
                                $data['created_until'],
                                fn ($query, $date) => $query->whereDate('created_at', '<=', $date)
                            );
                    }),
            ])
            ->actions([
                Actions\ViewAction::make()
                    ->modalHeading('Activity Log Details')
                    ->modalContent(fn ($record) => view('filament.resources.activity-logs.view-log', ['record' => $record])),

                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),

                    // Bulk cleanup old logs
                    Actions\BulkAction::make('cleanup_old')
                        ->label('Delete Old Logs (90+ days)')
                        ->icon('heroicon-m-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function () {
                            $count = \App\Models\ActivityLog::where('created_at', '<', now()->subDays(90))->delete();

                            \Filament\Notifications\Notification::make()
                                ->success()
                                ->title('Old Logs Deleted')
                                ->body($count . ' log(s) older than 90 days have been deleted.')
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('30s'); // Auto-refresh every 30 seconds
    }
}
