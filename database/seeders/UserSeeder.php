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
            [
                'email' => 'so.upbrs@gmail.com',
                'password' => 's0sigapUPBRS',
                'role' => User::ROLE_SO,
            ],
            [
                'email' => 'syafira.so.intern@gmail.com',
                'password' => 'interns0sigap',
                'role' => User::ROLE_SO,
            ],
            [
                'email' => 'bunga.so.intern@gmail.com',
                'password' => 'interns0sigap',
                'role' => User::ROLE_SO,
            ],
            [
                'email' => 'sigap@gmail.com',
                'password' => 'Sigap123_',
                'role' => User::ROLE_SO,
            ],
            [
                'email' => 'cbm.upbrs@gmail.com',
                'password' => 'cbmsigapUPBRS',
                'role' => User::ROLE_CBM,
            ],
            [
                'email' => 'tester.upbrs@gmail.com',
                'password' => 'testersigapUPBRS',
                'role' => User::ROLE_TESTER,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'password' => Hash::make($user['password']),
                    'role' => $user['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
