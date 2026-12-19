<?php

namespace Tests\Feature;

use App\Models\OutsideActivity;
use App\Models\Task;
use App\Models\User;
use App\Services\ClashDetector;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClashTest extends TestCase
{
    use RefreshDatabase;

    public function test_detects_clash_in_three_day_window(): void
    {
        $user = User::factory()->create(['weekly_capacity_hours' => 21]); // 3 jam/hari, 9 jam per jendela
        $day = Carbon::parse('2027-01-05');

        $task = Task::create([
            'created_by' => $user->id, 'assigned_to' => $user->id,
            'title' => 'Laporan', 'priority' => 'high', 'status' => 'todo',
            'estimated_hours' => 8, 'deadline' => $day->copy()->setTime(10, 0),
        ]);
        $activity = OutsideActivity::create([
            'user_id' => $user->id, 'title' => 'Kepanitiaan',
            'start_date' => $day, 'end_date' => $day->copy()->addDays(2), 'hours_per_day' => 1,
        ]);

        $byDay = fn () => Task::all()->groupBy(fn ($t) => $t->deadline->format('Y-m-d'));
        $detector = app(ClashDetector::class);

        // 8 jam tugas + 3 jam kegiatan = 11 > 9
        $this->assertNotNull($detector->check($user, $day->copy(), $byDay(), collect([$activity])));

        // 2 jam tugas + 3 jam kegiatan = 5 <= 9
        $task->update(['estimated_hours' => 2]);
        $this->assertNull($detector->check($user, $day->copy(), $byDay(), collect([$activity])));
    }

    public function test_activity_end_date_cannot_be_before_start(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('activities.store'), [
            'title' => 'Lomba', 'start_date' => '2027-01-10',
            'end_date' => '2027-01-05', 'hours_per_day' => 2,
        ])->assertSessionHasErrors('end_date');
    }
}