<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersonalTaskTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $extra = []): array
    {
        return $extra + [
            'title' => 'Laporan Basis Data',
            'priority' => 'high',
            'course_name' => 'Basis Data',
            'estimated_hours' => 4,
            'deadline' => '2026-12-10 14:00',
        ];
    }

    private function personalTask(User $user, array $extra = []): Task
    {
        return Task::create($extra + [
            'created_by' => $user->id,
            'title' => 'Tugas pribadi',
            'priority' => 'medium',
            'status' => 'todo',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('tasks.create'))->assertRedirect('/login');
        $this->post(route('tasks.store'), $this->payload())->assertRedirect('/login');
    }

    public function test_user_can_create_personal_task(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('tasks.create'))->assertOk();
        $this->actingAs($user)->post(route('tasks.store'), $this->payload())
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('tasks', [
            'created_by' => $user->id,
            'group_id' => null,
            'assigned_to' => null,
            'title' => 'Laporan Basis Data',
            'status' => 'todo',
        ]);

        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('Laporan Basis Data');
    }

    public function test_title_and_priority_are_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('tasks.store'), ['title' => '', 'priority' => ''])
            ->assertSessionHasErrors(['title', 'priority']);
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_owner_can_update_and_completed_at_follows_status(): void
    {
        $user = User::factory()->create();
        $task = $this->personalTask($user);

        $this->actingAs($user)->put(route('tasks.update', $task), $this->payload(['status' => 'done']))
            ->assertSessionHasNoErrors();
        $task->refresh();
        $this->assertSame('done', $task->status);
        $this->assertNotNull($task->completed_at);

        $this->actingAs($user)->put(route('tasks.update', $task), $this->payload(['status' => 'todo']));
        $this->assertNull($task->fresh()->completed_at);
    }

    public function test_quick_status_button_marks_task_done(): void
    {
        $user = User::factory()->create();
        $task = $this->personalTask($user);

        $this->actingAs($user)->patch(route('tasks.status', $task), ['status' => 'done'])
            ->assertSessionHasNoErrors();

        $this->assertSame('done', $task->fresh()->status);
        $this->assertNotNull($task->fresh()->completed_at);
    }

    public function test_owner_can_delete_task(): void
    {
        $user = User::factory()->create();
        $task = $this->personalTask($user);

        $this->actingAs($user)->delete(route('tasks.destroy', $task))->assertRedirect(route('dashboard'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_other_user_cannot_edit_update_or_delete(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $task = $this->personalTask($owner);

        $this->actingAs($intruder)->get(route('tasks.edit', $task))->assertForbidden();
        $this->actingAs($intruder)->put(route('tasks.update', $task), $this->payload())->assertForbidden();
        $this->actingAs($intruder)->patch(route('tasks.status', $task), ['status' => 'done'])->assertForbidden();
        $this->actingAs($intruder)->delete(route('tasks.destroy', $task))->assertForbidden();

        $this->assertSame('Tugas pribadi', $task->fresh()->title);
    }

    public function test_group_task_cannot_be_managed_through_personal_routes(): void
    {
        $user = User::factory()->create();
        $group = Group::create(['name' => 'Kelompok Tes', 'owner_id' => $user->id]);
        $groupTask = Task::create([
            'created_by' => $user->id,
            'group_id' => $group->id,
            'title' => 'Tugas kelompok',
            'priority' => 'low',
            'status' => 'todo',
        ]);

        $this->actingAs($user)->get(route('tasks.edit', $groupTask))->assertForbidden();
        $this->actingAs($user)->delete(route('tasks.destroy', $groupTask))->assertForbidden();
        $this->assertDatabaseHas('tasks', ['id' => $groupTask->id]);
    }
}