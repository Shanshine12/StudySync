<?php

namespace Tests\Feature;

use App\Models\OutsideActivity;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/calendar')->assertRedirect('/login');
    }

    public function test_empty_dashboard_and_calendar_can_be_opened(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee(__('A fresh start.'));
        $this->actingAs($user)->get('/calendar')->assertOk()->assertDontSee('Bentrok terdeteksi');
    }

    public function test_dashboard_counts_only_own_tasks(): void
    {
        // Rabu 2 Des 2026 pukul 10.00; minggu ini = Senin 30 Nov s/d Minggu 6 Des.
        $this->travelTo(now()->setDate(2026, 12, 2)->setTime(10, 0));

        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->task($user, 'Selesai', 'done', now()->subDay(), ['course_name' => 'Basis Data', 'completed_at' => now()]);
        $this->task($user, 'Telat', 'todo', now()->subWeek(), ['course_name' => 'Basis Data']);
        $this->task($user, 'Hari ini', 'in_progress', now()->setTime(20, 0));
        $this->task($user, 'Minggu ini', 'todo', now()->addDays(3));
        $this->task($user, 'Jauh', 'todo', now()->addDays(30));
        $this->task($other, 'Punya orang lain', 'todo', now()->addDay());

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertViewHas('week', ['total' => 3, 'done' => 1, 'open' => 3, 'allDone' => 1])
            ->assertViewHas('upcoming', fn ($u) => $u->pluck('title')->all() === ['Telat', 'Hari ini', 'Minggu ini'])
            ->assertViewHas('courses', fn ($c) => $c['Basis Data'] === ['active' => 1, 'progress' => 50])
            ->assertViewHas('weekly', fn ($w) => $w->count() === 5 && $w->last() === 1)
            ->assertDontSee('Punya orang lain');
    }

    public function test_calendar_shows_month_and_detects_clash(): void
    {
        $user = User::factory()->create();
        $this->task($user, 'Final Project', 'todo', now()->setDate(2027, 1, 15)->setTime(12, 0), ['estimated_hours' => 10]);
        OutsideActivity::create([
            'user_id' => $user->id, 'title' => 'Rector Cup',
            'start_date' => '2027-01-14', 'end_date' => '2027-01-16', 'hours_per_day' => 4,
        ]);

        $this->actingAs($user)->get('/calendar?month=2027-01')
            ->assertOk()
            ->assertSee(['Januari 2027', 'Final Project', 'Rector Cup', 'Bentrok terdeteksi'])
            ->assertViewHas('clash', fn ($c) => $c['date']->toDateString() === '2027-01-15'
                && $c['taskHours'] === 10.0 && $c['activityHours'] === 8.0); // jendela 15-17 Jan: 2 hari x 4 jam

        $this->actingAs($user)->get('/calendar?month=abc')->assertOk();
    }

    private function task(User $user, string $title, string $status, $deadline, array $extra = []): Task
    {
        return Task::create([
            'created_by' => $user->id,
            'assigned_to' => $user->id,
            'title' => $title,
            'status' => $status,
            'deadline' => $deadline,
        ] + $extra);
    }
}
