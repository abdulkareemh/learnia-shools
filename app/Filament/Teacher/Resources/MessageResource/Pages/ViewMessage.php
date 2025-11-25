<?php

namespace App\Filament\Teacher\Resources\MessageResource\Pages;

use App\Filament\Teacher\Resources\MessageResource;
use Filament\Actions;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components as SchemaComponents;
use Filament\Schemas\Schema;

class ViewMessage extends ViewRecord
{
    protected static string $resource = MessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                SchemaComponents\Section::make('Message Details')
                    ->schema([
                        InfolistComponents\TextEntry::make('course.title')
                            ->label('Course'),

                        InfolistComponents\TextEntry::make('student.user.name')
                            ->label('Student'),

                        InfolistComponents\TextEntry::make('student.user.phone')
                            ->label('Student Phone'),

                        InfolistComponents\IconEntry::make('read_at')
                            ->label('Read Status')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('gray')
                            ->getStateUsing(fn ($record) => $record->read_at !== null)
                            ->formatStateUsing(fn ($state) => $state ? 'Read' : 'Unread'),

                        InfolistComponents\TextEntry::make('created_at')
                            ->label('Sent At')
                            ->dateTime(),

                        InfolistComponents\TextEntry::make('read_at')
                            ->label('Read At')
                            ->dateTime()
                            ->placeholder('Not read yet'),
                    ])
                    ->columns(3),

                SchemaComponents\Section::make('Message Content')
                    ->schema([
                        InfolistComponents\TextEntry::make('body')
                            ->label('Message')
                            ->prose()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
