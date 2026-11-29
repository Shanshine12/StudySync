<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_view_personal_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_new_account_has_a_working_empty_dashboard(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')
            ->assertOk()->assertSee('A fresh start.')->assertSee('On your list.')
            ->assertViewHas('tasks', fn ($tasks) => $tasks->isEmpty())
            ->assertViewHas('completed', 0);
    }

    public function test_dashboard_shows_only_own_assignments_and_personal_tasks(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $outsider = User::factory()->create();
        $group = Group::create(['name' => 'Study circle', 'owner_id' => $owner->id]);
        $group->members()->attach($member);
        Task::create(['created_by' => $owner->id, 'assigned_to' => $member->id, 'group_id' => $group->id, 'title' => 'Member assignment', 'status' => 'in_progress']);
        Task::create(['created_by' => $owner->id, 'assigned_to' => $owner->id, 'group_id' => $group->id, 'title' => 'Owner assignment']);
        Task::create(['created_by' => $member->id, 'title' => 'Personal unassigned']);
        Task::create(['created_by' => $outsider->id, 'assigned_to' => $outsider->id, 'title' => 'Private outsider task']);

        $this->actingAs($member)->get('/dashboard')->assertOk()
            ->assertSee('Member assignment')->assertSee('Personal unassigned')
            ->assertDontSee('Owner assignment')->assertDontSee('Private outsider task')
            ->assertViewHas('tasks', fn ($tasks) => $tasks->count() === 2);
        $this->actingAs($owner)->get('/dashboard')->assertOk()->assertDontSee('Member assignment');
    }

    public function test_former_group_member_cannot_see_its_assigned_tasks(): void
    {
        $owner = User::factory()->create();
        $former = User::factory()->create();
        $group = Group::create(['name' => 'Private group', 'owner_id' => $owner->id]);
        Task::create(['created_by' => $owner->id, 'assigned_to' => $former->id, 'group_id' => $group->id, 'title' => 'Removed member task']);
        $this->actingAs($former)->get('/dashboard')->assertOk()->assertDontSee('Removed member task');
    }

    public function test_statistics_distinguish_completed_upcoming_and_overdue_tasks(): void
    {
        $user = User::factory()->create();
        foreach ([['done', now()->subDay()], ['todo', now()->addDay()], ['in_progress', now()->subDay()], ['todo', null]] as [$status, $deadline]) {
            Task::create(['created_by' => $user->id, 'assigned_to' => $user->id, 'title' => 'Task '.$status, 'course_name' => 'Web Programming', 'status' => $status, 'deadline' => $deadline, 'completed_at' => $status === 'done' ? now() : null]);
        }
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertViewHas('completed', 1)
            ->assertViewHas('dueSoon', 1)->assertViewHas('overdue', 1)
            ->assertViewHas('active', fn ($active) => $active->count() === 3)
            ->assertViewHas('courses', fn ($courses) => $courses->first()['completed'] === 1 && $courses->first()['total'] === 4)
            ->assertViewHas('weeks', fn ($weeks) => $weeks->last()['count'] === 1);
    }

    public function test_component_gallery_renders_and_user_content_is_escaped(): void
    {
        $this->get('/ui-kit')->assertOk()->assertSee('StudySync UI kit.');
        $user = User::factory()->create(['name' => '<script>alert(1)</script>']);
        $this->actingAs($user)->get('/dashboard')->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
