<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Beranda: progres minggu ini, deadline terdekat, progres per mata kuliah. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $tasks = $this->tasksOf($user);
        $open = $tasks->where('status', '!=', 'done');

        $weekStart = now()->startOfWeek(Carbon::MONDAY);
        $weekEnd = now()->endOfWeek(Carbon::SUNDAY);
        $thisWeek = $tasks->filter(fn (Task $t) => $t->deadline?->between($weekStart, $weekEnd));

        $week = [
            'total' => $thisWeek->count(),
            'done' => $thisWeek->where('status', 'done')->count(),
            // Deadline 7 hari ke depan (plus yang terlambat), supaya hari Minggu tetap kelihatan deadline besok.
            'open' => $open->filter(fn (Task $t) => $t->deadline?->lte(now()->addDays(7)->endOfDay()))->count(),
            'allDone' => $tasks->where('status', 'done')->count(),
        ];

        // Tugas belum selesai, yang terlambat ikut paling atas karena urut deadline.
        $upcoming = $open->whereNotNull('deadline')->take(3)->values();

        $courses = $tasks->groupBy(fn (Task $t) => $t->course_name ?: 'Lainnya')
            ->map(fn (Collection $c) => [
                'active' => $c->where('status', '!=', 'done')->count(),
                'progress' => (int) round($c->where('status', 'done')->count() / $c->count() * 100),
            ])
            ->sortByDesc('active');

        // Jumlah tugas selesai per minggu, 5 minggu terakhir.
        $weekly = collect(range(4, 0))->mapWithKeys(function (int $ago) use ($tasks, $weekStart) {
            $from = $weekStart->copy()->subWeeks($ago);
            $count = $tasks->filter(fn (Task $t) => $t->completed_at?->between($from, $from->copy()->endOfWeek(Carbon::SUNDAY)))->count();

            return [$from->locale(app()->getLocale())->translatedFormat('j M') => $count];
        });

                // Data tambahan untuk tampilan baru
        $groups = $user->groups()->with('members:id,name')
            ->withCount(['members', 'tasks', 'tasks as completed_tasks_count' => fn ($q) => $q->where('status', 'done')])
            ->latest('groups.created_at')->get();

        $courseProgress = $tasks->groupBy(fn (Task $t) => $t->course_name ?: 'Tanpa mata kuliah')
            ->map(fn (Collection $items, $name) => [
                'name' => $name,
                'total' => $items->count(),
                'completed' => $items->where('status', 'done')->count(),
                'active' => $items->where('status', '!=', 'done')->count(),
            ])->values();

        $weeks = $weekly
            ->map(fn ($count, $label) => ['label' => $label, 'count' => $count])
            ->values()->take(-4)->values();

         $taskList = Task::with('group')
            ->visibleTo($user)
            ->search($request->query('q'))
            ->ofStatus($request->query('status'))
            ->orderByRaw("status = 'done'")
            ->orderByRaw('deadline is null')->orderBy('deadline')
            ->paginate(6)
            ->withQueryString()
            ->fragment('tugas');
        return view('dashboard', [
            'week' => $week,
            'upcoming' => $upcoming,
            'courses' => $courses,
            'weekly' => $weekly,
            'tasks' => $tasks->sortBy(fn (Task $t) => $t->status === 'done' ? 1 : 0)->values(),
            'active' => $open,
            'completed' => $week['allDone'],
            'dueSoon' => $open->filter(fn (Task $t) => $t->deadline?->between(now(), now()->addDays(7)))->count(),
            'overdue' => $open->filter(fn (Task $t) => $t->deadline?->isPast())->count(),
            'groups' => $groups,
            'courseProgress' => $courseProgress,
            'weeks' => $weeks,
            'taskList' => $taskList,
        ]);
    }

    /** Kalender bulanan (mulai Senin) berisi deadline + kegiatan di luar tugas. ?month=YYYY-MM */
    public function calendar(Request $request): View
    {
        $user = $request->user();
        $month = (string) $request->query('month');
        $start = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)
            ? Carbon::createFromFormat('Y-m-d', $month.'-01')->startOfDay()
            : now()->startOfMonth();

        $gridStart = $start->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $start->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $tasksByDay = $this->tasksOf($user)->whereNotNull('deadline')
            ->groupBy(fn (Task $t) => $t->deadline->format('Y-m-d'));
        $activities = $user->outsideActivities()
            ->whereDate('start_date', '<=', $gridEnd)
            ->whereDate('end_date', '>=', $gridStart)
            ->get();

        $weeks = [];
        $clash = null;
        for ($day = $gridStart->copy(); $day->lte($gridEnd); $day->addDay()) {
            $tasks = $tasksByDay->get($day->format('Y-m-d'), collect());
            $acts = $activities->filter(fn ($a) => $day->between($a->start_date, $a->end_date->copy()->endOfDay()))->values();
            // Bentrok = ada deadline tugas yang belum selesai di hari yang sama dengan kegiatan lain.
            $isClash = $acts->isNotEmpty() && $tasks->contains(fn (Task $t) => $t->status !== 'done');

            if ($isClash && ! $clash && $day->month === $start->month) {
                $clash = [
                    'date' => $day->copy(),
                    'tasks' => $tasks->where('status', '!=', 'done'),
                    'activities' => $acts,
                    'taskHours' => (float) $tasks->where('status', '!=', 'done')->sum('estimated_hours'),
                    'activityHours' => (float) $acts->sum('hours_per_day'),
                ];
            }

            $weeks[intdiv($gridStart->diffInDays($day), 7)][] = [
                'date' => $day->copy(),
                'inMonth' => $day->month === $start->month,
                'isToday' => $day->isToday(),
                'tasks' => $tasks,
                'activities' => $acts,
                'clash' => $isClash,
            ];
        }

        return view('calendar', [
            'label' => $start->copy()->locale(app()->getLocale())->translatedFormat('F Y'),
            'prev' => $start->copy()->subMonth()->format('Y-m'),
            'next' => $start->copy()->addMonth()->format('Y-m'),
            'weeks' => $weeks,
            'clash' => $clash,
        ]);
    }

    /** Tugas milik user: yang ditugaskan kepadanya, atau tugas pribadi buatannya. */
    private function tasksOf(User $user): Collection
    {
        return Task::with('group')
            ->where(fn ($q) => $q->where('assigned_to', $user->id)
                ->orWhere(fn ($q) => $q->whereNull('group_id')->where('created_by', $user->id)))
            ->orderByRaw('deadline is null')->orderBy('deadline')
            ->get();
    }
}
