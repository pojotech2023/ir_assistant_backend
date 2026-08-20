<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'user@gmail.com';
        $password = 'User@123';

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Test User',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('----------------------------------------------------');
        $this->command->info(' User login seeded:');
        $this->command->info(" Email:    {$email}");
        $this->command->info(" Password: {$password}");
        $this->command->info(' Login at /login — please change this password after first login.');
        $this->command->info('----------------------------------------------------');
    }
}
