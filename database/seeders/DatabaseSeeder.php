<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'panitia@pemira.ac.id'],
            [
                'name' => 'Panitia Pemilu Raya',
                'password' => Hash::make('PasswordPanitia123!'),
                'role' => 'admin',
            ]
        );
    }
}
