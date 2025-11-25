<?php

namespace App\Filament\Teacher\Resources\MessageResource\Pages;

use App\Filament\Teacher\Resources\MessageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMessages extends ListRecords
{
    protected static string $resource = MessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Send Message'),
        ];
    }
}
