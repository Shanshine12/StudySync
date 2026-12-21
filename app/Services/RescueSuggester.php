<?php

namespace App\Services;

use App\Models\Group;
use App\Models\MemberUnavailability;
use App\Models\Task;
use App\Models\User;

class RescueSuggester
{
    /** Batas beban setelah menerima tugas (persen). */
    public const MAX_LOAD = 85;

    public function __construct(private WorkloadCalculator $workload)
    {
    }

    /**
     * Usulan pembagian ulang tugas milik anggota yang berhalangan.
     * Tugas aktif dalam rentang berhalangan diurutkan dari prioritas tertinggi;
     * tiap tugas diusulkan ke anggota dengan beban terendah yang tetap <= 85% setelah menerimanya.
     * Tidak ada yang dipindahkan di sini: hasilnya hanya usulan untuk disetujui ketua.
     *
     * @return array<int, array{task: Task, from: User, to: ?User, before: ?int, after: ?int}>
     */
    public function suggest(Group $group, MemberUnavailability $absence): array
    {
        $absent = $absence->user;
        $from = $absence->start_date->copy()->startOfDay();
        $until = $absence->end_date->copy()->endOfDay();

        // Beban awal tiap anggota lain (jam terpakai dan kapasitas).
        $loads = [];
        foreach ($group->members()->get() as $member) {
            if ($member->id === $absent->id) {
                continue;
            }
            $w = $this->workload->forUser($member);
            $loads[$member->id] = [
                'user' => $member,
                'hours' => $w['task_hours'] + $w['activity_hours'],
                'capacity' => $w['capacity'],
            ];
        }

        $others = $group->unavailabilities()->where('user_id', '!=', $absent->id)->get();

        $tasks = Task::where('group_id', $group->id)
            ->where('assigned_to', $absent->id)
            ->where('status', '!=', 'done')
            ->whereBetween('deadline', [$from, $until])
            ->get()
            ->sortBy(fn (Task $t) => [['high' => 0, 'medium' => 1, 'low' => 2][$t->priority] ?? 3, $t->deadline->timestamp])
            ->values();

        $plan = [];
        foreach ($tasks as $task) {
            $hours = (float) $task->estimated_hours;
            $best = null;

            foreach ($loads as $id => $load) {
                // Lewati anggota yang juga berhalangan pada hari deadline tugas ini.
                $busy = $others->contains(fn ($o) => (int) $o->user_id === $id
                    && $task->deadline->between($o->start_date->copy()->startOfDay(), $o->end_date->copy()->endOfDay()));
                if ($busy) {
                    continue;
                }

                $before = (int) round($load['hours'] / $load['capacity'] * 100);
                $after = (int) round(($load['hours'] + $hours) / $load['capacity'] * 100);

                if ($after > self::MAX_LOAD) {
                    continue;
                }
                if ($best === null || $before < $best['before'] || ($before === $best['before'] && $after < $best['after'])) {
                    $best = ['id' => $id, 'before' => $before, 'after' => $after];
                }
            }

            if ($best) {
                $loads[$best['id']]['hours'] += $hours; // beban bertambah untuk tugas berikutnya
            }

            $plan[] = [
                'task' => $task,
                'from' => $absent,
                'to' => $best ? $loads[$best['id']]['user'] : null,
                'before' => $best['before'] ?? null,
                'after' => $best['after'] ?? null,
            ];
        }

        return $plan;
    }
}
