<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\MemberUnavailability;
use App\Models\OutsideActivity;
use App\Models\User;
use Illuminate\Database\Seeder;

class AvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        $u = User::pluck('id', 'name');
        $final = Group::where('name', 'Final Project Web Programming')->firstOrFail();

        // Contoh kegiatan di luar tugas, dipakai untuk deteksi bentrok deadline.
        OutsideActivity::create([
            'user_id' => $u['Shanaa'],
            'title' => 'Panitia Rector Cup',
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'hours_per_day' => 4,
        ]);

        // Contoh anggota berhalangan, dipakai untuk demo Rescue Mode.
        MemberUnavailability::create([
            'user_id' => $u['Joshua'],
            'group_id' => $final->id,
            'start_date' => now()->addDays(2)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
        ]);
    }
}
