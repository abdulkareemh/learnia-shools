<?php

namespace App\Filament\Resources\ActivityLogs;

use App\Filament\Resources\ActivityLogs\Pages\ListActivityLogs;
use App\Filament\Resources\ActivityLogs\Tables\ActivityLogsTable;
use App\Models\ActivityLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlineClipboardDocumentList;

    protected static ?string $navigationLabel = 'Activity Logs';

    // protected static ?string $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 10;

    public static function table(Table $table): Table
    {
        return ActivityLogsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('loggable')
            ->latest('created_at');
    }

    public static function canCreate(): bool
    {
        return false; // Activity logs are system-generated only
    }

    public static function canEdit($record): bool
    {
        return false; // Activity logs are read-only
    }

    public static function canDelete($record): bool
    {
        return true; // Allow admins to delete old logs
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
            'index' => ListActivityLogs::route('/'),
        ];
    }
}
