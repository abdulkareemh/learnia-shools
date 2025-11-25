<?php

namespace App\Filament\Resources\StudyYears\Pages;

use App\Filament\Resources\StudyYears\StudyYearResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudyYear extends EditRecord
{
    protected static string $resource = StudyYearResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
