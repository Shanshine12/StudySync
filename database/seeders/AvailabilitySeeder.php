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

        // Kegiatan di luar tugas, dipakai untuk beban kerja dan deteksi bentrok deadline.
        // Shanaa: kepanitiaan yang menutupi deadline tugas, sehingga muncul "Bentrok" di kalender.
        OutsideActivity::create([
            'user_id' => $u['Shanaa'],
            'title' => 'Panitia Rector Cup',
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'hours_per_day' => 4,
        ]);

        OutsideActivity::create([
            'user_id' => $u['Erlangga'],
            'title' => 'Lomba Hackathon',
            'start_date' => now()->addDays(2)->toDateString(),
            'end_date' => now()->addDays(4)->toDateString(),
            'hours_per_day' => 2,
        ]);

        // Anggota berhalangan, dipakai untuk demo Rescue Mode (rencana pengembangan).
        MemberUnavailability::create([
            'user_id' => $u['Joshua'],
            'group_id' => $final->id,
            'start_date' => now()->addDays(2)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
        ]);
    }
}
