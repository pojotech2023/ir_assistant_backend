<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@gmail.com';
        $password = 'Admin@123';

        Admin::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'IR Assist Admin',
                'password' => Hash::make($password),
            ]
        );

        $this->command->info('----------------------------------------------------');
        $this->command->info(' Admin login seeded:');
        $this->command->info(" Email:    {$email}");
        $this->command->info(" Password: {$password}");
        $this->command->info(' Login at /admin/login — please change this password after first login.');
        $this->command->info('----------------------------------------------------');
    }
}
