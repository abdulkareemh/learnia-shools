<?php

namespace App\Filament\Resources\Teachers\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Information')
                    ->schema([
                        TextInput::make('user.name')
                            ->label('Name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('user.email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('user.phone')
                            ->label('Phone')
                            ->tel()
                            ->maxLength(20),
                    ])
                    ->columns(2),

                Section::make('Teacher Information')
                    ->schema([
                        TextInput::make('specialization')
                            ->label('Specialization')
                            ->maxLength(255),
                        Textarea::make('bio')
                            ->label('Bio')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Account Status')
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Active Account')
                            ->default(true)
                            ->helperText('Inactive accounts cannot login'),

                        Toggle::make('is_approved')
                            ->label('Approved')
                            ->default(false)
                            ->helperText('Teachers must be approved to access the panel'),

                        Select::make('account_status')
                            ->label('Account Status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                                'suspended' => 'Suspended',
                                'pending_approval' => 'Pending Approval',
                            ])
                            ->default('pending_approval')
                            ->required(),

                        DateTimePicker::make('last_login_at')
                            ->label('Last Login')
                            ->disabled()
                            ->displayFormat('M d, Y H:i'),
                    ])->columns(2),

                Section::make('System Information')
                    ->schema([
                        Placeholder::make('created_at')
                            ->label('Created')
                            ->content(fn ($record) => $record?->created_at?->format('M d, Y H:i')),

                        Placeholder::make('updated_at')
                            ->label('Last Updated')
                            ->content(fn ($record) => $record?->updated_at?->format('M d, Y H:i')),

                        Placeholder::make('courses_count')
                            ->label('Total Courses')
                            ->content(fn ($record) => $record?->courses_count ?? 0),
                    ])->columns(3)
                    ->hidden(fn ($record) => $record === null),
            ]);
    }
}
