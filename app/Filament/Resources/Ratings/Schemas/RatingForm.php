<?php

namespace App\Filament\Resources\Ratings\Schemas;

use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RatingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Rating Information')
                    ->schema([
                        Placeholder::make('course')
                            ->label('Course')
                            ->content(fn ($record) => $record?->course?->title ?? 'N/A'),

                        Placeholder::make('student')
                            ->label('Student')
                            ->content(fn ($record) => $record?->student?->name ?? 'N/A'),

                        Placeholder::make('stars')
                            ->label('Rating')
                            ->content(fn ($record) => $record ? str_repeat('⭐', $record->stars) . " ({$record->stars}/5)" : 'N/A'),

                        Textarea::make('comment')
                            ->label('Comment')
                            ->disabled()
                            ->rows(4),

                        Placeholder::make('created_at')
                            ->label('Submitted On')
                            ->content(fn ($record) => $record?->created_at?->format('M d, Y H:i')),
                    ])
                    ->columns(2),

                Section::make('Moderation')
                    ->schema([
                        Toggle::make('is_visible')
                            ->label('Visible to Public')
                            ->helperText('Hide inappropriate or spam ratings')
                            ->inline(false),
                    ]),
            ]);
    }
}
