<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** CRUD tugas pribadi. Tugas kelompok diurus GroupTaskController. */
class TaskController extends Controller
{
    public function create(Request $request): View
    {
        return view('tasks.create', ['courses' => $this->courseSuggestions($request)]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $data['status'] ?? 'todo';

        Task::create($data + [
            'created_by' => $request->user()->id,
            'group_id' => null,
            'assigned_to' => null,
            'completed_at' => $this->completedAt($data['status'], null),
        ]);

        return redirect()->route('dashboard')->with('status', __('Tugas berhasil dibuat.'));
    }

    public function edit(Request $request, Task $task): View
    {
        Gate::authorize('update', $task);

        return view('tasks.edit', [
            'task' => $task,
            'courses' => $this->courseSuggestions($request),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        // Hak akses sudah dicek di UpdateTaskRequest::authorize().
        $data = $request->validated();
        $data['status'] = $data['status'] ?? $task->status;
        $data['completed_at'] = $this->completedAt($data['status'], $task->completed_at);

        $task->update($data);

        return redirect()->route('dashboard')->with('status', __('Tugas berhasil diperbarui.'));
    }

    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()->route('dashboard')->with('status', __('Tugas berhasil dihapus.'));
    }

    /** Ganti status cepat dari Beranda (tombol "Selesai"). */
    public function status(Request $request, Task $task): RedirectResponse
    {
        Gate::authorize('update', $task);

        $status = $request->validate([
            'status' => ['required', Rule::in(['todo', 'in_progress', 'done'])],
        ])['status'];

        $task->update([
            'status' => $status,
            'completed_at' => $this->completedAt($status, $task->completed_at),
        ]);

        return back()->with('status', __('Status tugas diperbarui.'));
    }

    /** completed_at dipakai grafik mingguan di Beranda, jadi wajib ikut berubah. */
    private function completedAt(string $status, $current)
    {
        return $status === 'done' ? ($current ?? now()) : null;
    }

    private function courseSuggestions(Request $request)
    {
        return Task::where('created_by', $request->user()->id)
            ->whereNotNull('course_name')
            ->distinct()->orderBy('course_name')
            ->pluck('course_name');
    }
}