<?php

namespace App\Filament\Resources\StudyYears\Pages;

use App\Filament\Resources\StudyYears\StudyYearResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudyYears extends ListRecords
{
    protected static string $resource = StudyYearResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
