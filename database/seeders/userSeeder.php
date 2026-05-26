<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $totalVenue = 12; 

        for ($i = 1; $i <= $totalVenue; $i++) {
            User::create([
                'name'     => "Owner Venue $i",
                'email'    => "owner$i@lapangin.id",
                'password' => Hash::make('password'),
                'role'     => 'owner',
                'phone'    => "08123" . rand(100000, 999999),
            ]);
        }

        $users = [
            ['name' => 'Andi Rachman', 'email' => 'andi@example.com'],
            ['name' => 'Dwi Kurniawan', 'email' => 'dwi@example.com'],
            ['name' => 'Fajar Santoso', 'email' => 'fajar@example.com'],
            ['name' => 'Rizal Hidayat', 'email' => 'rizal@example.com'],
            ['name' => 'Admin Test', 'email' => 'test@lapangin.id'],
        ];

        foreach ($users as $u) {
            User::create([
                'name'     => $u['name'],
                'email'    => $u['email'],
                'password' => Hash::make('password'),
                'role'     => 'user',
                'phone'    => "0896" . rand(100000, 999999),
            ]);
        }
    }
}