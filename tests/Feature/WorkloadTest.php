<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\OutsideActivity;
use App\Models\Task;
use App\Models\User;
use App\Services\WorkloadCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_workload_percentage_and_zone(): void
    {
        $user = User::factory()->create(['weekly_capacity_hours' => 20]);

        Task::create([
            'created_by' => $user->id, 'assigned_to' => $user->id,
            'title' => 'Tugas A', 'priority' => 'high', 'status' => 'todo',
            'estimated_hours' => 10, 'deadline' => now()->addDays(2),
        ]);
        Task::create([ // sudah selesai, tidak dihitung
            'created_by' => $user->id, 'assigned_to' => $user->id,
            'title' => 'Tugas B', 'priority' => 'low', 'status' => 'done',
            'estimated_hours' => 5, 'deadline' => now()->addDays(1),
        ]);
        OutsideActivity::create([
            'user_id' => $user->id, 'title' => 'Kepanitiaan',
            'start_date' => today(), 'end_date' => today()->addDay(), 'hours_per_day' => 2,
        ]);

        $result = app(WorkloadCalculator::class)->forUser($user);

        // (10 jam tugas + 2 hari x 2 jam) / 20 = 70%
        $this->assertSame(70, $result['percent']);
        $this->assertSame('aman', $result['zone']);
        $this->assertSame('waspada', app(WorkloadCalculator::class)->zone(71));
        $this->assertSame('overload', app(WorkloadCalculator::class)->zone(86));
    }

    public function test_only_members_can_open_workload_page(): void
    {
        $this->withoutVite();

        $owner = User::factory()->create();
        $group = Group::create(['name' => 'Tim Uji', 'owner_id' => $owner->id]);
        $outsider = User::factory()->create();

        $this->actingAs($owner)->get(route('groups.workload', $group))->assertOk();
        $this->actingAs($outsider)->get(route('groups.workload', $group))->assertForbidden();
    }
}