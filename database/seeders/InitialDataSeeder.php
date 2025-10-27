<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pengaduan;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Seed Users data
        $users = [
            [
                'id' => 1,
                'nik' => '12345',
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'phone' => '082117569494',
                'email_verified_at' => null,
                'password' => Hash::make('password'),
                'remember_token' => null,
                'roles' => 'ADMIN',
                'created_at' => '2021-01-07 08:00:38',
                'updated_at' => '2021-01-07 08:00:38'
            ],
            [
                'id' => 2,
                'nik' => '2343242',
                'name' => 'Masyarakat',
                'email' => 'user@gmail.com',
                'phone' => '02319051669',
                'email_verified_at' => null,
                'password' => Hash::make('password'),
                'remember_token' => null,
                'roles' => 'USER',
                'created_at' => '2021-01-07 11:40:35',
                'updated_at' => '2021-01-07 11:40:35'
            ],
            [
                'id' => 3,
                'nik' => '12345678912',
                'name' => 'Petugas',
                'email' => 'petugas@gmail.com',
                'phone' => '082117569492',
                'email_verified_at' => null,
                'password' => Hash::make('password'),
                'remember_token' => null,
                'roles' => 'PETUGAS',
                'created_at' => '2021-01-12 22:16:18',
                'updated_at' => '2021-01-12 22:16:18'
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        // Seed Pengaduans data (including soft deleted ones for demonstration)
        $pengaduans = [
            [
                'id' => 1,
                'user_nik' => '2343242',
                'name' => 'Masyarakat',
                'user_id' => 2,
                'description' => 'Tes',
                'image' => 'assets/laporan/Lt1Rm0Of3EDr9kjPlBIfPJWZij9wMVE26HdazPEL',
                'status' => 'Belum di Proses',
                'deleted_at' => '2021-02-01 16:45:46',
                'created_at' => '2021-02-01 16:44:28',
                'updated_at' => '2021-02-01 16:45:46'
            ],
            [
                'id' => 2,
                'user_nik' => '2343242',
                'name' => 'Masyarakat',
                'user_id' => 2,
                'description' => 'Tes Pengaduan',
                'image' => 'assets/laporan/HnpbFqHtJ7Gzw9VzyMV1fbP57n0OcGIrMKOxI7on.jpg',
                'status' => 'Belum di Proses',
                'deleted_at' => '2021-02-01 16:51:40',
                'created_at' => '2021-02-01 16:46:18',
                'updated_at' => '2021-02-01 16:51:40'
            ],
            [
                'id' => 3,
                'user_nik' => '2343242',
                'name' => 'Masyarakat',
                'user_id' => 2,
                'description' => 'Tes Lagi',
                'image' => 'assets/laporan/Sje3m13aYTZadifj0G0Da1FfPIi1OIdP6DfCp9t5.jpg',
                'status' => 'Belum di Proses',
                'deleted_at' => '2021-02-01 16:51:44',
                'created_at' => '2021-02-01 16:47:49',
                'updated_at' => '2021-02-01 16:51:44'
            ]
        ];

        // Insert pengaduans with withTrashed to include soft deleted records
        foreach ($pengaduans as $pengaduan) {
            Pengaduan::withTrashed()->create($pengaduan);
        }

        $this->command->info('Initial data seeded successfully!');
    }
}
