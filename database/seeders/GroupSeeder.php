<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public function run(): void
    {
        $ids = User::pluck('id', 'name');

        // Kelompok 1: semua anggota. Pembuat otomatis menjadi owner (lihat Group::booted).
        $final = Group::create([
            'name' => 'Final Project Web Programming',
            'course_name' => 'Web Programming',
            'invite_code' => 'SYNC-4K7P', // kode tetap supaya mudah dipakai saat demo
            'owner_id' => $ids['Shanaa'],
        ]);

        $others = collect($ids)->except('Shanaa')->mapWithKeys(fn ($id) => [
            $id => ['role' => 'member', 'joined_at' => now()],
        ])->all();
        $final->members()->attach($others);

        // Kelompok 2: empat anggota, kode dibuat otomatis.
        $basisData = Group::create([
            'name' => 'Tugas Besar Basis Data',
            'course_name' => 'Basis Data',
            'owner_id' => $ids['Erlangga'],
        ]);

        $basisData->members()->attach([
            $ids['Shanaa'] => ['role' => 'member', 'joined_at' => now()],
            $ids['Joshua'] => ['role' => 'member', 'joined_at' => now()],
            $ids['Owen'] => ['role' => 'member', 'joined_at' => now()],
        ]);
    }
}
