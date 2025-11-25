<?php

namespace App\Filament\Resources\Students\Tables;

use Filament\Actions;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('grade_year')
                    ->label('Grade')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_phone_verified')
                    ->label('Phone Verified')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('account_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'gray',
                        'suspended' => 'warning',
                        'banned' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('enrollments_count')
                    ->label('Enrollments')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('last_login_at')
                    ->label('Last Login')
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),

                Tables\Filters\SelectFilter::make('account_status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'suspended' => 'Suspended',
                        'banned' => 'Banned',
                    ]),

                Tables\Filters\TernaryFilter::make('is_phone_verified')
                    ->label('Phone Verified'),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),

                // Force Logout Action
                Actions\Action::make('force_logout')
                    ->label('Force Logout')
                    ->icon('heroicon-m-arrow-left-on-rectangle')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        // Delete all user sessions
                        $record->sessions()->delete();

                        // Revoke all tokens
                        $record->tokens()->delete();

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Student Logged Out')
                            ->body('All sessions have been terminated.')
                            ->send();
                    }),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),

                    // Bulk Activate
                    Actions\BulkAction::make('activate')
                        ->label('Activate Selected')
                        ->icon('heroicon-m-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each(function ($record) {
                                $record->update([
                                    'is_active' => true,
                                    'account_status' => 'active',
                                ]);
                            });

                            \Filament\Notifications\Notification::make()
                                ->success()
                                ->title('Students Activated')
                                ->body($records->count() . ' student(s) activated successfully.')
                                ->send();
                        }),

                    // Bulk Deactivate
                    Actions\BulkAction::make('deactivate')
                        ->label('Deactivate Selected')
                        ->icon('heroicon-m-x-circle')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each(function ($record) {
                                $record->update([
                                    'is_active' => false,
                                    'account_status' => 'inactive',
                                ]);

                                // Force logout deactivated users
                                $record->sessions()->delete();
                                $record->tokens()->delete();
                            });

                            \Filament\Notifications\Notification::make()
                                ->warning()
                                ->title('Students Deactivated')
                                ->body($records->count() . ' student(s) deactivated and logged out.')
                                ->send();
                        }),

                    // Bulk Suspend
                    Actions\BulkAction::make('suspend')
                        ->label('Suspend Selected')
                        ->icon('heroicon-m-pause-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each(function ($record) {
                                $record->update([
                                    'is_active' => false,
                                    'account_status' => 'suspended',
                                ]);

                                // Force logout suspended users
                                $record->sessions()->delete();
                                $record->tokens()->delete();
                            });

                            \Filament\Notifications\Notification::make()
                                ->danger()
                                ->title('Students Suspended')
                                ->body($records->count() . ' student(s) suspended and logged out.')
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
