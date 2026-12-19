<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Notifications\Notification;

class DeadlineReminder extends Notification
{
    /** @param  string  $stage  h24 (kurang dari 24 jam), h3 (kurang dari 3 jam), atau overdue (terlewat) */
    public function __construct(public Task $task, public string $stage = 'h24')
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'group_id' => $this->task->group_id,
            'group' => $this->task->group?->name,
            'title' => $this->task->title,
            'deadline' => $this->task->deadline->toIso8601String(),
            'stage' => $this->stage,
        ];
    }
}
