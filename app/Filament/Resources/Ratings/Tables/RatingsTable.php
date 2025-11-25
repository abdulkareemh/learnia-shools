<?php

namespace App\Filament\Resources\Ratings\Tables;

use Filament\Actions;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class RatingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('course.title')
                    ->label('Course')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->course?->title),

                Tables\Columns\TextColumn::make('student.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('stars')
                    ->label('Rating')
                    ->formatStateUsing(fn ($state) => str_repeat('⭐', $state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('comment')
                    ->label('Comment')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->comment)
                    ->searchable()
                    ->wrap(),

                Tables\Columns\IconColumn::make('is_visible')
                    ->label('Visible')
                    ->boolean()
                    ->sortable()
                    ->action(
                        Tables\Actions\Action::make('toggle_visibility')
                            ->label(fn ($record) => $record->is_visible ? 'Hide' : 'Show')
                            ->requiresConfirmation()
                            ->action(function ($record) {
                                $record->update(['is_visible' => !$record->is_visible]);

                                \Filament\Notifications\Notification::make()
                                    ->success()
                                    ->title('Visibility Updated')
                                    ->body('Rating visibility has been changed.')
                                    ->send();
                            })
                    ),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_visible')
                    ->label('Visibility')
                    ->placeholder('All ratings')
                    ->trueLabel('Visible only')
                    ->falseLabel('Hidden only'),

                Tables\Filters\SelectFilter::make('stars')
                    ->label('Rating')
                    ->options([
                        '5' => '⭐⭐⭐⭐⭐ (5 stars)',
                        '4' => '⭐⭐⭐⭐ (4 stars)',
                        '3' => '⭐⭐⭐ (3 stars)',
                        '2' => '⭐⭐ (2 stars)',
                        '1' => '⭐ (1 star)',
                    ]),

                Tables\Filters\SelectFilter::make('course_id')
                    ->label('Course')
                    ->relationship('course', 'title')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('needs_moderation')
                    ->label('Needs Moderation')
                    ->toggle()
                    ->query(fn ($query) => $query->where('is_visible', false)),
            ])
            ->actions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),

                // Quick Hide Action
                Actions\Action::make('hide')
                    ->label('Hide')
                    ->icon('heroicon-m-eye-slash')
                    ->color('warning')
                    ->visible(fn ($record) => $record->is_visible)
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['is_visible' => false]);

                        \Filament\Notifications\Notification::make()
                            ->warning()
                            ->title('Rating Hidden')
                            ->body('This rating is now hidden from public view.')
                            ->send();
                    }),

                // Quick Show Action
                Actions\Action::make('show')
                    ->label('Show')
                    ->icon('heroicon-m-eye')
                    ->color('success')
                    ->visible(fn ($record) => !$record->is_visible)
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['is_visible' => true]);

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Rating Visible')
                            ->body('This rating is now visible to the public.')
                            ->send();
                    }),

                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),

                    // Bulk Hide
                    Actions\BulkAction::make('hide')
                        ->label('Hide Selected')
                        ->icon('heroicon-m-eye-slash')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each->update(['is_visible' => false]);

                            \Filament\Notifications\Notification::make()
                                ->warning()
                                ->title('Ratings Hidden')
                                ->body($records->count() . ' rating(s) have been hidden.')
                                ->send();
                        }),

                    // Bulk Show
                    Actions\BulkAction::make('show')
                        ->label('Show Selected')
                        ->icon('heroicon-m-eye')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each->update(['is_visible' => true]);

                            \Filament\Notifications\Notification::make()
                                ->success()
                                ->title('Ratings Visible')
                                ->body($records->count() . ' rating(s) are now visible.')
                                ->send();
                        }),

                    // Bulk Approve (for moderation queue)
                    Actions\BulkAction::make('approve')
                        ->label('Approve Selected')
                        ->icon('heroicon-m-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each->update(['is_visible' => true]);

                            \Filament\Notifications\Notification::make()
                                ->success()
                                ->title('Ratings Approved')
                                ->body($records->count() . ' rating(s) approved successfully.')
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
