<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupTaskTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $member;
    private User $outsider;
    private Group $group;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create();
        $this->member = User::factory()->create();
        $this->outsider = User::factory()->create();

        // Pembuat kelompok otomatis jadi owner (diatur model Group).
        $this->group = Group::create([
            'name' => 'Kelompok Tes',
            'course_name' => 'Web Programming',
            'owner_id' => $this->owner->id,
        ]);
        $this->group->members()->attach($this->member->id, ['role' => 'member', 'joined_at' => now()]);
    }

    private function makeTask(array $extra = [], ?Group $group = null): Task
    {
        return Task::create($extra + [
            'created_by' => $this->owner->id,
            'group_id' => ($group ?? $this->group)->id,
            'title' => 'Rancang ERD',
            'priority' => 'medium',
            'status' => 'todo',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->post(route('groups.tasks.store', $this->group), ['title' => 'x', 'priority' => 'low'])
            ->assertRedirect('/login');
    }

    public function test_owner_can_create_task_and_it_is_logged(): void
    {
        $this->actingAs($this->owner)
            ->post(route('groups.tasks.store', $this->group), [
                'title' => 'Siapkan README',
                'priority' => 'high',
                'assigned_to' => $this->member->id,
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tasks', [
            'group_id' => $this->group->id,
            'title' => 'Siapkan README',
            'assigned_to' => $this->member->id,
            'status' => 'todo',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'group_id' => $this->group->id,
            'action' => 'created_task',
        ]);
    }

    public function test_title_is_required(): void
    {
        $this->actingAs($this->owner)
            ->post(route('groups.tasks.store', $this->group), ['title' => '', 'priority' => 'low'])
            ->assertSessionHasErrors('title');
    }

    public function test_member_and_outsider_cannot_create_task(): void
    {
        $payload = ['title' => 'Tugas ilegal', 'priority' => 'low'];

        $this->actingAs($this->member)
            ->post(route('groups.tasks.store', $this->group), $payload)->assertForbidden();
        $this->actingAs($this->outsider)
            ->post(route('groups.tasks.store', $this->group), $payload)->assertForbidden();

        $this->assertDatabaseMissing('tasks', ['title' => 'Tugas ilegal']);
    }

    public function test_cannot_assign_task_to_non_member(): void
    {
        $this->actingAs($this->owner)
            ->post(route('groups.tasks.store', $this->group), [
                'title' => 'Salah orang',
                'priority' => 'low',
                'assigned_to' => $this->outsider->id,
            ])
            ->assertSessionHasErrors('assigned_to');

        $this->assertDatabaseMissing('tasks', ['title' => 'Salah orang']);
    }

    public function test_only_owner_can_assign_task(): void
    {
        $task = $this->makeTask();

        $this->actingAs($this->member)
            ->patch(route('groups.tasks.assign', [$this->group, $task]), ['assigned_to' => $this->member->id])
            ->assertForbidden();

        $this->actingAs($this->owner)
            ->patch(route('groups.tasks.assign', [$this->group, $task]), ['assigned_to' => $this->member->id])
            ->assertSessionHasNoErrors();

        $this->assertSame($this->member->id, $task->fresh()->assigned_to);
    }

    public function test_assignee_can_update_status_and_completed_at_is_set(): void
    {
        $task = $this->makeTask(['assigned_to' => $this->member->id]);

        $this->actingAs($this->member)
            ->patch(route('groups.tasks.status', [$this->group, $task]), ['status' => 'done'])
            ->assertSessionHasNoErrors();

        $task->refresh();
        $this->assertSame('done', $task->status);
        $this->assertNotNull($task->completed_at);
    }

    public function test_member_cannot_change_status_of_someone_elses_task(): void
    {
        $task = $this->makeTask(['assigned_to' => $this->owner->id]);

        $this->actingAs($this->member)
            ->patch(route('groups.tasks.status', [$this->group, $task]), ['status' => 'done'])
            ->assertForbidden();

        $this->assertSame('todo', $task->fresh()->status);
    }

    public function test_only_owner_can_delete_task(): void
    {
        $task = $this->makeTask();

        $this->actingAs($this->member)
            ->delete(route('groups.tasks.destroy', [$this->group, $task]))
            ->assertForbidden();
        $this->assertDatabaseHas('tasks', ['id' => $task->id]);

        $this->actingAs($this->owner)
            ->delete(route('groups.tasks.destroy', [$this->group, $task]));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_task_of_another_group_cannot_be_touched_via_this_group(): void
    {
        $otherGroup = Group::create(['name' => 'Kelompok Lain', 'owner_id' => $this->owner->id]);
        $foreignTask = $this->makeTask(['title' => 'Tugas kelompok lain'], $otherGroup);

        $this->actingAs($this->owner)
            ->patch(route('groups.tasks.status', [$this->group, $foreignTask]), ['status' => 'done'])
            ->assertNotFound();
    }

    public function test_member_can_comment_but_outsider_cannot(): void
    {
        $task = $this->makeTask();

        $this->actingAs($this->member)
            ->post(route('groups.tasks.comments.store', [$this->group, $task]), ['body' => 'Siap dikerjakan'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('comments', ['task_id' => $task->id, 'body' => 'Siap dikerjakan']);

        $this->actingAs($this->outsider)
            ->post(route('groups.tasks.comments.store', [$this->group, $task]), ['body' => 'Nyelonong'])
            ->assertForbidden();
        $this->assertDatabaseMissing('comments', ['body' => 'Nyelonong']);
    }
}