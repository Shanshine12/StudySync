<?php

namespace App\Services;

use App\Models\OutsideActivity;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class ClashDetector
{
    public const WINDOW_DAYS = 3;

    /** Daya tampung satu jendela (jam) = kapasitas mingguan / 7 x lama jendela. */
    public function windowCapacity(User $user): float
    {
        return max(1, (int) $user->weekly_capacity_hours) / 7 * self::WINDOW_DAYS;
    }

    /**
     * @param  Collection  $tasksByDay  tanggal 'Y-m-d' => koleksi tugas yang deadline-nya hari itu
     * @param  Collection  $activities  kegiatan luar milik user
     * @return array|null  null jika tidak bentrok
     */
    public function check(User $user, CarbonInterface $day, Collection $tasksByDay, Collection $activities): ?array
    {
        // Hanya hari yang punya deadline tugas aktif yang ditandai bentrok.
        $todays = $tasksByDay->get($day->format('Y-m-d'), collect())->where('status', '!=', 'done');
        if ($todays->isEmpty()) {
            return null;
        }

        $tasks = collect();
        $overlapping = collect();
        $taskHours = 0.0;
        $activityHours = 0.0;

        for ($i = 0; $i < self::WINDOW_DAYS; $i++) {
            $d = $day->copy()->addDays($i);

            $due = $tasksByDay->get($d->format('Y-m-d'), collect())->where('status', '!=', 'done');
            $tasks = $tasks->merge($due);
            $taskHours += (float) $due->sum('estimated_hours');

            $acts = $activities->filter(
                fn (OutsideActivity $a) => $d->between($a->start_date, $a->end_date->copy()->endOfDay())
            );
            $overlapping = $overlapping->merge($acts);
            $activityHours += (float) $acts->sum('hours_per_day');
        }

        $capacity = $this->windowCapacity($user);

        if ($overlapping->isEmpty() || $taskHours + $activityHours <= $capacity) {
            return null;
        }

        return [
            'tasks' => $tasks->unique('id')->values(),
            'activities' => $overlapping->unique('id')->values(),
            'taskHours' => round($taskHours, 1),
            'activityHours' => round($activityHours, 1),
            'capacity' => round($capacity, 1),
        ];
    }
}