<?php

namespace App\Filament\Resources\Teachers\Tables;

use Filament\Actions;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class TeachersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('specialization')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_approved')
                    ->label('Approved')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('account_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'gray',
                        'suspended' => 'warning',
                        'pending_approval' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('courses_count')
                    ->label('Courses')
                    ->counts('courses')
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

                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('Approved'),

                Tables\Filters\SelectFilter::make('account_status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'suspended' => 'Suspended',
                        'pending_approval' => 'Pending Approval',
                    ]),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),

                // Approve Teacher Action
                Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-m-check-badge')
                    ->color('success')
                    ->visible(fn ($record) => !$record->is_approved)
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update([
                            'is_approved' => true,
                            'is_active' => true,
                            'account_status' => 'active',
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Teacher Approved')
                            ->body($record->user->name . ' has been approved.')
                            ->send();
                    }),

                // Force Logout Action
                Actions\Action::make('force_logout')
                    ->label('Force Logout')
                    ->icon('heroicon-m-arrow-left-on-rectangle')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        // Revoke all tokens for the associated user
                        $record->user->tokens()->delete();

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Teacher Logged Out')
                            ->body('All sessions have been terminated.')
                            ->send();
                    }),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),

                    // Bulk Approve
                    Actions\BulkAction::make('approve')
                        ->label('Approve Selected')
                        ->icon('heroicon-m-check-badge')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each(function ($record) {
                                $record->update([
                                    'is_approved' => true,
                                    'is_active' => true,
                                    'account_status' => 'active',
                                ]);
                            });

                            \Filament\Notifications\Notification::make()
                                ->success()
                                ->title('Teachers Approved')
                                ->body($records->count() . ' teacher(s) approved successfully.')
                                ->send();
                        }),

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
                                ->title('Teachers Activated')
                                ->body($records->count() . ' teacher(s) activated successfully.')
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

                                // Force logout deactivated teachers
                                $record->user->tokens()->delete();
                            });

                            \Filament\Notifications\Notification::make()
                                ->warning()
                                ->title('Teachers Deactivated')
                                ->body($records->count() . ' teacher(s) deactivated and logged out.')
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

                                // Force logout suspended teachers
                                $record->user->tokens()->delete();
                            });

                            \Filament\Notifications\Notification::make()
                                ->danger()
                                ->title('Teachers Suspended')
                                ->body($records->count() . ' teacher(s) suspended and logged out.')
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
