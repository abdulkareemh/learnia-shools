<?php

namespace App\Filament\Resources\ActivityLogs\Pages;

use App\Filament\Resources\ActivityLogs\ActivityLogResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListActivityLogs extends ListRecords
{
    protected static string $resource = ActivityLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export')
                ->label('Export to CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(function () {
                    return response()->streamDownload(function () {
                        $logs = \App\Models\ActivityLog::with('loggable')->latest()->get();

                        $csv = fopen('php://output', 'w');

                        // Headers
                        fputcsv($csv, [
                            'ID',
                            'User Type',
                            'User Name',
                            'Action',
                            'Description',
                            'IP Address',
                            'User Agent',
                            'Date & Time',
                        ]);

                        // Data
                        foreach ($logs as $log) {
                            $userName = 'Unknown';
                            if ($log->loggable instanceof \App\Models\Student) {
                                $userName = $log->loggable->name ?? 'Unknown';
                            } elseif ($log->loggable instanceof \App\Models\Teacher) {
                                $userName = $log->loggable->user->name ?? 'Unknown';
                            } elseif ($log->loggable instanceof \App\Models\User) {
                                $userName = $log->loggable->name ?? 'Unknown';
                            }

                            fputcsv($csv, [
                                $log->id,
                                str_replace('App\\Models\\', '', $log->loggable_type),
                                $userName,
                                $log->action,
                                $log->description,
                                $log->ip_address,
                                $log->user_agent,
                                $log->created_at->format('Y-m-d H:i:s'),
                            ]);
                        }

                        fclose($csv);
                    }, 'activity-logs-' . now()->format('Y-m-d-His') . '.csv');
                }),

            Actions\Action::make('cleanup')
                ->label('Cleanup Old Logs')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Delete Old Activity Logs?')
                ->modalDescription('This will permanently delete all activity logs older than 90 days.')
                ->action(function () {
                    $count = \App\Models\ActivityLog::where('created_at', '<', now()->subDays(90))->delete();

                    \Filament\Notifications\Notification::make()
                        ->success()
                        ->title('Cleanup Complete')
                        ->body($count . ' log(s) older than 90 days have been deleted.')
                        ->send();
                }),
        ];
    }
}
