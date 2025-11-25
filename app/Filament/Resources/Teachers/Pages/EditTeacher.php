<?php

namespace App\Filament\Resources\Teachers\Pages;

use App\Filament\Resources\Teachers\TeacherResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTeacher extends EditRecord
{
    protected static string $resource = TeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load user data into the form
        $data['user']['name'] = $this->record->user->name;
        $data['user']['email'] = $this->record->user->email;
        $data['user']['phone'] = $this->record->user->phone;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Handle user data separately
        if (isset($data['user'])) {
            $this->record->user()->update($data['user']);
            unset($data['user']);
        }

        return $data;
    }
}
