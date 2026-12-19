<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Notifications\DeadlineReminder;
use Carbon\CarbonInterface;
use Illuminate\Console\Command;

class SendDeadlineReminders extends Command
{
    protected $signature = 'reminders:send';

    protected $description = 'Kirim pengingat dalam aplikasi: 24 jam sebelum, 3 jam sebelum, dan saat terlewat';

    public function handle(): int
    {
        $tasks = Task::with(['assignee', 'creator', 'group'])
            ->where('status', '!=', 'done')
            ->whereNotNull('deadline')
            ->whereBetween('deadline', [now()->subDay(), now()->addDay()])
            ->get();

        $sent = 0;

        foreach ($tasks as $task) {
            // Penerima: anggota yang ditugaskan, atau pembuat untuk tugas pribadi.
            $user = $task->assignee ?? ($task->group_id === null ? $task->creator : null);

            if (! $user) {
                continue;
            }

            $stage = $this->stageFor($task->deadline);

            // Satu pengingat per tugas, per tahap, per deadline.
            $alreadySent = $user->reminders()
                ->where('data->task_id', $task->id)
                ->where('data->stage', $stage)
                ->where('data->deadline', $task->deadline->toIso8601String())
                ->exists();

            if ($alreadySent) {
                continue;
            }

            $user->notify(new DeadlineReminder($task, $stage));
            $sent++;
        }

        $this->info("{$sent} pengingat dikirim.");

        return self::SUCCESS;
    }

    private function stageFor(CarbonInterface $deadline): string
    {
        return match (true) {
            $deadline->isPast() => 'overdue',
            $deadline->lte(now()->addHours(3)) => 'h3',
            default => 'h24',
        };
    }
}
