<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@leen.com'],
            [
                'name' => 'System Administrator',
                'email' => 'admin@leen.com',
                'phone' => '+971501234567',
                'password' => Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create Teacher Users
        $teachers = [
            [
                'name' => 'Dr. Ahmed Al-Mansouri',
                'email' => 'ahmed@leen.com',
                'phone' => '+971501234568',
                'specialization' => 'Mathematics',
                'bio' => 'PhD in Mathematics with 15 years of teaching experience.',
            ],
            [
                'name' => 'Prof. Sara Al-Zahra',
                'email' => 'sara@leen.com',
                'phone' => '+971501234569',
                'specialization' => 'Physics',
                'bio' => 'Professor of Physics with expertise in quantum mechanics.',
            ],
            [
                'name' => 'Dr. Omar Hassan',
                'email' => 'omar@leen.com',
                'phone' => '+971501234570',
                'specialization' => 'Chemistry',
                'bio' => 'Chemistry expert with focus on organic chemistry.',
            ],
            [
                'name' => 'Ms. Fatima Al-Rashid',
                'email' => 'fatima@leen.com',
                'phone' => '+971501234571',
                'specialization' => 'Arabic Language',
                'bio' => 'Arabic literature and language specialist.',
            ],
            [
                'name' => 'Dr. Khalid Al-Maktoum',
                'email' => 'khalid@leen.com',
                'phone' => '+971501234572',
                'specialization' => 'English Language',
                'bio' => 'English language and literature expert.',
            ],
        ];

        foreach ($teachers as $teacherData) {
            $user = User::firstOrCreate(
                ['email' => $teacherData['email']],
                [
                    'name' => $teacherData['name'],
                    'email' => $teacherData['email'],
                    'phone' => $teacherData['phone'],
                    'password' => Hash::make('password'),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            Teacher::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'user_id' => $user->id,
                    'specialization' => $teacherData['specialization'],
                    'bio' => $teacherData['bio'],
                ]
            );
        }

        // Create Student Users
        $students = [
            [
                'name' => 'Ali Mohammed',
                'email' => 'ali@student.com',
                'phone' => '+971501234580',
                'grade_year' => 'Grade 10',
            ],
            [
                'name' => 'Noor Ahmed',
                'email' => 'noor@student.com',
                'phone' => '+971501234581',
                'grade_year' => 'Grade 11',
            ],
            [
                'name' => 'Hassan Ali',
                'email' => 'hassan@student.com',
                'phone' => '+971501234582',
                'grade_year' => 'Grade 9',
            ],
            [
                'name' => 'Maryam Omar',
                'email' => 'maryam@student.com',
                'phone' => '+971501234583',
                'grade_year' => 'Grade 12',
            ],
            [
                'name' => 'Zaid Khalil',
                'email' => 'zaid@student.com',
                'phone' => '+971501234584',
                'grade_year' => 'Grade 10',
            ],
            [
                'name' => 'Layla Hassan',
                'email' => 'layla@student.com',
                'phone' => '+971501234585',
                'grade_year' => 'Grade 11',
            ],
            [
                'name' => 'Mahmoud Farid',
                'email' => 'mahmoud@student.com',
                'phone' => '+971501234586',
                'grade_year' => 'Grade 9',
            ],
            [
                'name' => 'Amira Saeed',
                'email' => 'amira@student.com',
                'phone' => '+971501234587',
                'grade_year' => 'Grade 12',
            ],
        ];

        foreach ($students as $studentData) {
            $user = User::firstOrCreate(
                ['email' => $studentData['email']],
                [
                    'name' => $studentData['name'],
                    'email' => $studentData['email'],
                    'phone' => $studentData['phone'],
                    'password' => Hash::make('password'),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            Student::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'user_id' => $user->id,
                    'grade_year' => $studentData['grade_year'],
                ]
            );
        }
    }
}