<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Nama, email, peran, kapasitas jam per minggu (dibuat bervariasi supaya
        // halaman Beban kerja menampilkan zona aman, waspada, dan overload).
        $users = [
            ['Shanaa', 'shanaa@studysync.test', 'admin', 30],
            ['Erlangga', 'erlangga@studysync.test', 'user', 20],
            ['Joshua', 'joshua@studysync.test', 'user', 18],
            ['Owen', 'owen@studysync.test', 'user', 25],
            ['Diego', 'diego@studysync.test', 'user', 20],
            ['Pandu', 'pandu6@studysync.test', 'user', 15],
        ];

        User::unguarded(function () use ($users) {
            foreach ($users as [$name, $email, $role, $capacity]) {
                User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => 'password', // di-hash otomatis oleh cast pada model User
                        'role' => $role,
                        'weekly_capacity_hours' => $capacity,
                        'email_verified_at' => now(),
                    ]
                );
            }
        });
    }
}
