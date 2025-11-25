<?php

namespace App\Filament\Resources\Teachers\Pages;

use App\Filament\Resources\Teachers\TeacherResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;

class CreateTeacher extends CreateRecord
{
    protected static string $resource = TeacherResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Create user first if user data provided
        if (isset($data['user'])) {
            $user = User::create([
                'name' => $data['user']['name'],
                'email' => $data['user']['email'] ?? null,
                'phone' => $data['user']['phone'] ?? null,
                'password' => bcrypt('password'), // Default password
                'is_active' => true,
            ]);

            $data['user_id'] = $user->id;
            unset($data['user']);
        }

        return $data;
    }
}
