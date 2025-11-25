<?php

namespace App\Filament\Resources\Exams\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ExamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('course_id')
                    ->required()
                    ->numeric(),
                TextInput::make('title')
                    ->required(),
                TextInput::make('total_score')
                    ->required()
                    ->numeric()
                    ->default(100),
                Toggle::make('is_published')
                    ->required(),
            ]);
    }
}
