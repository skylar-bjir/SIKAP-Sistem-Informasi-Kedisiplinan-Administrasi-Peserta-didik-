<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin SIKAP',  'email' => 'admin@sikap.test',   'role' => User::ROLE_ADMIN],
            ['name' => 'Guru BK',      'email' => 'bk@sikap.test',      'role' => User::ROLE_COUNSELOR],
            ['name' => 'Staf Sekolah', 'email' => 'staf@sikap.test',    'role' => User::ROLE_STAFF],
            ['name' => 'OSIS Kedisiplinan', 'email' => 'osis@sikap.test', 'role' => User::ROLE_OSIS],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                    'role' => $data['role'],
                ]
            );
        }
    }
}