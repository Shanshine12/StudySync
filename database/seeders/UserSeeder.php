<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Ganti nama "Anggota 5" dan "Anggota 6" dengan nama anggota tim yang sebenarnya.
        $users = [
            ['Shanaa', 'shanaa@studysync.test', 'admin'],
            ['Erlangga', 'erlangga@studysync.test', 'user'],
            ['Joshua', 'joshua@studysync.test', 'user'],
            ['Owen', 'owen@studysync.test', 'user'],
            ['Diego', 'Diego@studysync.test', 'user'],
            ['Pandu', 'Pandu6@studysync.test', 'user'],
        ];

        User::unguarded(function () use ($users) {
            foreach ($users as [$name, $email, $role]) {
                User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => 'password', // di-hash otomatis oleh cast pada model User
                        'role' => $role,
                        'weekly_capacity_hours' => 20,
                        'email_verified_at' => now(),
                    ]
                );
            }
        });
    }
}
