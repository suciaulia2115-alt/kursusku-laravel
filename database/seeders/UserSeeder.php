<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // AKUN ADMIN
        User::firstOrCreate(
            ['email' => 'admin@kursusku.test'],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => 'Admin12345!',
                'role' => 'admin',
            ]
        );

        // AKUN OPERATOR
        User::updateOrCreate(
            ['email' => 'user@kursusku.test'],
            [
                'name' => 'Operator KursusKu',
                'username' => 'operator',
                'password' => 'User12345!',
                'role' => 'operator',
            ]
        );
    }
}
