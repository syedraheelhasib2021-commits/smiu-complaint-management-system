<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            throw new RuntimeException(
                'Demo accounts may only be seeded locally.'
            );
        }

        $users = [
            [
                'name' => 'System Administrator',
                'email' => 'admin@smiu.example.test',
                'student_id' => null,
                'department' => null,
                'phone' => null,
                'password' => 'DemoAdmin!2026',
                'role' => 'admin',
            ],
            [
                'name' => 'Demo Student One',
                'email' => 'student@smiu.example.test',
                'student_id' => 'DEMO-2026-001',
                'department' => 'Computer Science',
                'phone' => null,
                'password' => 'DemoStudent!2026',
                'role' => 'student',
            ],
            [
                'name' => 'Demo Student Two',
                'email' => 'student2@smiu.example.test',
                'student_id' => 'DEMO-2026-002',
                'department' => 'Software Engineering',
                'phone' => null,
                'password' => 'DemoStudent!2026',
                'role' => 'student',
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrNew([
                'email' => $data['email'],
            ]);

            if ($user->exists) {
                if ($user->role !== $data['role']) {
                    throw new RuntimeException(
                        'Demo account role conflict: '
                        . $data['email']
                    );
                }

                continue;
            }

            $user->forceFill([
                'name' => $data['name'],
                'email' => $data['email'],
                'student_id' => $data['student_id'],
                'department' => $data['department'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'role' => $data['role'],
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            $user->save();
        }
    }
}