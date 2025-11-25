<?php

namespace App\Filament\Resources\StudyYears\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StudyYearForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('sequence')
                    ->required()
                    ->numeric()
                    ->default(1),
            ]);
    }
}
