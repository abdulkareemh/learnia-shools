<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Student Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('phone')
                            ->required()
                            ->tel()
                            ->unique(ignoreRecord: true)
                            ->maxLength(20),

                        Forms\Components\TextInput::make('grade_year')
                            ->label('Grade Year')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(12),

                        Forms\Components\Toggle::make('is_phone_verified')
                            ->label('Phone Verified')
                            ->default(false),
                    ])->columns(2),

                Components\Section::make('Account Status')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active Account')
                            ->default(true)
                            ->helperText('Inactive accounts cannot login'),

                        Forms\Components\Select::make('account_status')
                            ->label('Account Status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                                'suspended' => 'Suspended',
                                'banned' => 'Banned',
                            ])
                            ->default('active')
                            ->required(),

                        Forms\Components\DateTimePicker::make('last_login_at')
                            ->label('Last Login')
                            ->disabled()
                            ->displayFormat('M d, Y H:i'),
                    ])->columns(3),

                Components\Section::make('System Information')
                    ->schema([
                        Forms\Components\Placeholder::make('created_at')
                            ->label('Created')
                            ->content(fn ($record) => $record?->created_at?->format('M d, Y H:i')),

                        Forms\Components\Placeholder::make('updated_at')
                            ->label('Last Updated')
                            ->content(fn ($record) => $record?->updated_at?->format('M d, Y H:i')),

                        Forms\Components\Placeholder::make('enrollments_count')
                            ->label('Total Enrollments')
                            ->content(fn ($record) => $record?->enrollments_count ?? 0),

                        Forms\Components\Placeholder::make('exam_attempts_count')
                            ->label('Exam Attempts')
                            ->content(fn ($record) => $record?->exam_attempts_count ?? 0),
                    ])->columns(4)
                    ->hidden(fn ($record) => $record === null),
            ]);
    }
}
