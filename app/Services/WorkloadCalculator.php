<?php

namespace App\Services;

use App\Models\Group;
use App\Models\OutsideActivity;
use App\Models\Task;
use App\Models\User;
use Carbon\CarbonImmutable;

class WorkloadCalculator
{
    public const WARNING_MAX = 70;
    public const OVERLOAD_ABOVE = 85;

    /** Beban satu anggota untuk 7 hari ke depan (mulai hari ini). */
    public function forUser(User $user): array
    {
        $start = CarbonImmutable::today();
        $end = $start->addDays(6);

        $taskHours = (float) Task::query()
            ->where('status', '!=', 'done')
            ->where(fn ($q) => $q
                ->where('assigned_to', $user->id)
                ->orWhere(fn ($q) => $q->whereNull('group_id')->where('created_by', $user->id)))
            ->where(fn ($q) => $q->whereNull('deadline')->orWhere('deadline', '<=', $end->endOfDay()))
            ->sum('estimated_hours');

        $activityHours = (float) OutsideActivity::query()
            ->where('user_id', $user->id)
            ->whereDate('start_date', '<=', $end)
            ->whereDate('end_date', '>=', $start)
            ->get()
            ->sum(function (OutsideActivity $activity) use ($start, $end) {
                $from = $activity->start_date->toImmutable()->max($start);
                $to = $activity->end_date->toImmutable()->min($end);

                return ((int) $from->diffInDays($to) + 1) * (float) $activity->hours_per_day;
            });

        $capacity = max(1, (int) $user->weekly_capacity_hours);
        $percent = (int) round(($taskHours + $activityHours) / $capacity * 100);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'task_hours' => $taskHours,
            'activity_hours' => $activityHours,
            'capacity' => $capacity,
            'percent' => $percent,
            'zone' => $this->zone($percent),
        ];
    }

    /** Beban semua anggota kelompok. */
    public function forGroup(Group $group): array
    {
        return $group->members()->orderBy('name')->get()
            ->map(fn (User $member) => $this->forUser($member))
            ->all();
    }

    public function zone(int $percent): string
    {
        return match (true) {
            $percent <= self::WARNING_MAX => 'aman',
            $percent <= self::OVERLOAD_ABOVE => 'waspada',
            default => 'overload',
        };
    }
}