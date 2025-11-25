<?php

namespace App\Filament\Resources\StudyYears;

use App\Filament\Resources\StudyYears\Pages\CreateStudyYear;
use App\Filament\Resources\StudyYears\Pages\EditStudyYear;
use App\Filament\Resources\StudyYears\Pages\ListStudyYears;
use App\Filament\Resources\StudyYears\Schemas\StudyYearForm;
use App\Filament\Resources\StudyYears\Tables\StudyYearsTable;
use App\Models\StudyYear;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StudyYearResource extends Resource
{
    protected static ?string $model = StudyYear::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return StudyYearForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudyYearsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudyYears::route('/'),
            'create' => CreateStudyYear::route('/create'),
            'edit' => EditStudyYear::route('/{record}/edit'),
        ];
    }
}
