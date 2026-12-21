<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Group;
use App\Models\MemberUnavailability;
use App\Models\Task;
use App\Models\User;
use App\Services\RescueSuggester;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RescueModeTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $absent;
    private User $light;
    private Group $group;
    private MemberUnavailability $absence;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create(['weekly_capacity_hours' => 20]);
        $this->absent = User::factory()->create(['weekly_capacity_hours' => 20]);
        $this->light = User::factory()->create(['weekly_capacity_hours' => 20]);

        $this->group = Group::create(['name' => 'Tim Rescue', 'owner_id' => $this->owner->id]);
        $this->group->members()->attach($this->absent->id, ['role' => 'member', 'joined_at' => now()]);
        $this->group->members()->attach($this->light->id, ['role' => 'member', 'joined_at' => now()]);

        $this->absence = MemberUnavailability::create([
            'user_id' => $this->absent->id, 'group_id' => $this->group->id,
            'start_date' => today()->toDateString(), 'end_date' => today()->addDays(5)->toDateString(),
        ]);
    }

    private function task(User $assignee, string $title, string $priority, float $hours, int $dayOffset = 2): Task
    {
        return Task::create([
            'created_by' => $this->owner->id, 'group_id' => $this->group->id, 'assigned_to' => $assignee->id,
            'title' => $title, 'priority' => $priority, 'status' => 'todo',
            'estimated_hours' => $hours, 'deadline' => now()->addDays($dayOffset),
        ]);
    }

    public function test_suggests_lightest_member_and_orders_by_priority(): void
    {
        $this->task($this->owner, 'Tugas ketua', 'medium', 10, 1); // ketua sudah 50%
        $low = $this->task($this->absent, 'Tugas rendah', 'low', 2);
        $high = $this->task($this->absent, 'Tugas tinggi', 'high', 4);

        $plan = app(RescueSuggester::class)->suggest($this->group, $this->absence);

        $this->assertSame([$high->id, $low->id], array_map(fn ($r) => $r['task']->id, $plan));
        $this->assertSame($this->light->id, $plan[0]['to']->id);
    }

    public function test_no_suggestion_when_everyone_would_exceed_85_percent(): void
    {
        $this->owner->update(['weekly_capacity_hours' => 4]);
        $this->light->update(['weekly_capacity_hours' => 4]);
        $this->task($this->absent, 'Tugas besar', 'high', 4); // 100% bila dipindahkan

        $plan = app(RescueSuggester::class)->suggest($this->group, $this->absence);

        $this->assertCount(1, $plan);
        $this->assertNull($plan[0]['to']);
    }

    public function test_owner_can_accept_and_move_is_logged_but_member_cannot(): void
    {
        $task = $this->task($this->absent, 'Tugas pindah', 'high', 3);
        $url = route('groups.unavailabilities.accept', [$this->group, $this->absence]);
        $payload = ['task_id' => $task->id, 'to_user_id' => $this->light->id];

        $this->actingAs($this->light)->post($url, $payload)->assertForbidden();
        $this->assertSame($this->absent->id, $task->refresh()->assigned_to);

        $this->actingAs($this->owner)->post($url, $payload)->assertRedirect();
        $this->assertSame($this->light->id, $task->refresh()->assigned_to);
        $this->assertTrue(ActivityLog::where('task_id', $task->id)->where('action', 'assigned_task')->exists());
    }

    public function test_member_can_only_mark_themselves_unavailable(): void
    {
        $url = route('groups.unavailabilities.store', $this->group);
        $dates = ['start_date' => today()->toDateString(), 'end_date' => today()->addDay()->toDateString()];

        $this->actingAs($this->light)->post($url, $dates + ['user_id' => $this->absent->id])->assertForbidden();
        $this->actingAs($this->light)->post($url, $dates + ['user_id' => $this->light->id])->assertRedirect();
        $this->assertTrue(MemberUnavailability::where('user_id', $this->light->id)->exists());
    }

    public function test_rescue_page_opens_for_members_only(): void
    {
        $this->withoutVite();
        $outsider = User::factory()->create();

        $this->actingAs($this->owner)->get(route('groups.rescue', $this->group))->assertOk();
        $this->actingAs($outsider)->get(route('groups.rescue', $this->group))->assertForbidden();
    }
}
