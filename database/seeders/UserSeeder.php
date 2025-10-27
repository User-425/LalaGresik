<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create Admin User
        User::create([
            'nik' => '12345',
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'phone' => '082117569494',
            'password' => Hash::make('password'),
            'roles' => 'ADMIN'
        ]);

        // Create Regular User
        User::create([
            'nik' => '2343242',
            'name' => 'Masyarakat',
            'email' => 'user@gmail.com',
            'phone' => '02319051669',
            'password' => Hash::make('password'),
            'roles' => 'USER'
        ]);

        // Create Petugas User
        User::create([
            'nik' => '12345678912',
            'name' => 'Petugas',
            'email' => 'petugas@gmail.com',
            'phone' => '082117569492',
            'password' => Hash::make('password'),
            'roles' => 'PETUGAS'
        ]);

        $this->command->info('Users seeded successfully!');
    }
}
