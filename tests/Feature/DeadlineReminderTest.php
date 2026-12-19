<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeadlineReminderTest extends TestCase
{
    use RefreshDatabase;

    private function makeTask(User $user, string $status, $deadline): Task
    {
        return Task::create([
            'created_by' => $user->id, 'assigned_to' => $user->id,
            'title' => 'Tugas '.$status, 'priority' => 'medium',
            'status' => $status, 'deadline' => $deadline,
        ]);
    }

    public function test_command_sends_reminders_per_stage_without_duplicates(): void
    {
        $user = User::factory()->create();

        $day = $this->makeTask($user, 'todo', now()->addHours(10));      // tahap h24
        $soon = $this->makeTask($user, 'todo', now()->addHours(2));      // tahap h3
        $late = $this->makeTask($user, 'todo', now()->subHours(3));      // tahap overdue
        $this->makeTask($user, 'todo', now()->addDays(5));               // masih jauh
        $this->makeTask($user, 'done', now()->addHours(3));              // sudah selesai

        $this->artisan('reminders:send')->assertSuccessful();
        $this->artisan('reminders:send')->assertSuccessful(); // dijalankan dua kali

        $this->assertSame(3, $user->notifications()->count());
        $this->assertEquals(
            [$day->id => 'h24', $soon->id => 'h3', $late->id => 'overdue'],
            $user->notifications->pluck('data.stage', 'data.task_id')->all()
        );
    }

    public function test_reminders_page_lists_and_marks_all_read(): void
    {
        $this->withoutVite();

        $user = User::factory()->create();
        $task = $this->makeTask($user, 'todo', now()->addHours(2));
        $this->artisan('reminders:send')->assertSuccessful();

        $this->actingAs($user)->get(route('reminders.index'))
            ->assertOk()
            ->assertSee($task->title);
        $this->assertSame(1, $user->unreadReminders()->count());

        $this->actingAs($user)->post(route('reminders.read'))->assertRedirect();
        $this->assertSame(0, $user->unreadReminders()->count());
    }
}
