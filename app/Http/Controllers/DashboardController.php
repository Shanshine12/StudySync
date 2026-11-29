<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        // Only this user's assignments, or their unassigned personal tasks.
        // Group assignments remain visible only while the user is a member.
        $tasks = Task::query()
            ->where(function ($query) use ($user) {
                $query->where('assigned_to', $user->id)
                    ->orWhere(function ($personal) use ($user) {
                        $personal->where('created_by', $user->id)
                            ->whereNull('group_id')->whereNull('assigned_to');
                    });
            })
            ->where(function ($query) use ($user) {
                $query->whereNull('group_id')->orWhereHas('group.members', fn ($members) => $members->where('users.id', $user->id));
            })
            ->with('group:id,name')
            ->orderByRaw("CASE WHEN status = 'done' THEN 1 ELSE 0 END")
            ->orderByRaw('CASE WHEN deadline IS NULL THEN 1 ELSE 0 END')
            ->orderBy('deadline')->orderBy('id')->get();

        $completed = $tasks->where('status', 'done')->count();
        $active = $tasks->where('status', '!=', 'done');
        $dueSoon = $active->filter(fn ($task) => $task->deadline && $task->deadline->between(now(), now()->addDays(7)))->count();
        $overdue = $active->filter(fn ($task) => $task->deadline && $task->deadline->isPast())->count();
        $groups = $user->groups()->with('members:id,name')
            ->withCount(['members', 'tasks', 'tasks as completed_tasks_count' => fn ($query) => $query->where('status', 'done')])
            ->latest('groups.created_at')->get();
        $courses = $tasks->groupBy(fn ($task) => $task->course_name ?: 'Tanpa mata kuliah')
            ->map(fn ($items, $name) => [
                'name' => $name, 'total' => $items->count(),
                'completed' => $items->where('status', 'done')->count(),
                'active' => $items->where('status', '!=', 'done')->count(),
            ])->values();
        $weeks = collect(range(3, 0))->map(function ($offset) use ($tasks) {
            $start = now()->startOfWeek()->subWeeks($offset);
            $end = $start->copy()->endOfWeek();

            return [
                'label' => $start->format('d/m'),
                'count' => $tasks->filter(fn ($task) => $task->status === 'done' && $task->completed_at && $task->completed_at->between($start, $end))->count(),
            ];
        });

        return view('dashboard', compact('tasks', 'completed', 'active', 'dueSoon', 'overdue', 'groups', 'courses', 'weeks'));
    }
}
