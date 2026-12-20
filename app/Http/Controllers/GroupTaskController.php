<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Group;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GroupTaskController extends Controller
{
    private function isGroupMember(User $user, Group $group): bool
    {
        return (int) $group->owner_id === (int) $user->id
            || DB::table('group_user')
                ->where('group_id', $group->id)
                ->where('user_id', $user->id)
                ->exists();
    }

    private function isGroupOwner(User $user, Group $group): bool
    {
        return (int) $group->owner_id === (int) $user->id
            || DB::table('group_user')
                ->where('group_id', $group->id)
                ->where('user_id', $user->id)
                ->where('role', 'owner')
                ->exists();
    }

    private function logActivity(int $groupId, int $userId, ?int $taskId, string $action, string $description): void
    {
        ActivityLog::create([
            'group_id' => $groupId,
            'user_id' => $userId,
            'task_id' => $taskId,
            'action' => $action,
            'description' => $description,
        ]);
    }

    public function store(Request $request, Group $group): RedirectResponse
    {
        $user = $request->user();

        if (! $this->isGroupOwner($user, $group)) {
            abort(403, __('Hanya ketua kelompok yang dapat membuat tugas kelompok.'));
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'course_name' => ['nullable', 'string', 'max:255'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'deadline' => ['nullable', 'date'],
        ]);

        if (! empty($validated['assigned_to'])) {
            $assignee = User::findOrFail($validated['assigned_to']);
            if (! $this->isGroupMember($assignee, $group)) {
                return back()->withErrors([
                    'assigned_to' => __('User yang ditugaskan bukan anggota kelompok ini.'),
                ]);
            }
        }

        DB::transaction(function () use ($group, $user, $validated) {
            $task = Task::create([
                'created_by' => $user->id,
                'group_id' => $group->id,
                'assigned_to' => $validated['assigned_to'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'course_name' => $validated['course_name'] ?? $group->course_name,
                'priority' => $validated['priority'],
                'status' => 'todo',
                'estimated_hours' => $validated['estimated_hours'] ?? null,
                'deadline' => $validated['deadline'] ?? null,
            ]);

            $desc = "{$user->name} membuat tugas kelompok '{$task->title}'.";
            if ($task->assigned_to) {
                $assigneeName = User::find($task->assigned_to)?->name ?? "User #{$task->assigned_to}";
                $desc .= " Ditugaskan ke {$assigneeName}.";
            }

            $this->logActivity($group->id, $user->id, $task->id, 'created_task', $desc);
        });

        return back()->with('status', __('Tugas kelompok berhasil dibuat.'));
    }

    public function assign(Request $request, Group $group, Task $task): RedirectResponse
    {
        abort_unless((int) $task->group_id === (int) $group->id, 404);

        $user = $request->user();

        if (! $this->isGroupOwner($user, $group)) {
            abort(403, __('Hanya ketua kelompok yang dapat menugaskan anggota.'));
        }

        $validated = $request->validate([
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $newAssigneeId = $validated['assigned_to'] ?? null;

        if ($newAssigneeId !== null) {
            $assignee = User::findOrFail($newAssigneeId);
            if (! $this->isGroupMember($assignee, $group)) {
                return back()->withErrors([
                    'assigned_to' => __('User yang ditugaskan bukan anggota kelompok ini.'),
                ]);
            }
        }

        DB::transaction(function () use ($group, $task, $user, $newAssigneeId) {
            $oldAssigneeName = $task->assignee?->name ?? 'Belum ada';
            $task->update(['assigned_to' => $newAssigneeId]);
            $task->refresh();
            $newAssigneeName = $task->assignee?->name ?? 'Belum ada';

            $this->logActivity(
                $group->id,
                $user->id,
                $task->id,
                'assigned_task',
                "{$user->name} mengubah penugasan '{$task->title}' dari {$oldAssigneeName} menjadi {$newAssigneeName}."
            );
        });

        return back()->with('status', __('Penugasan anggota berhasil diperbarui.'));
    }

    public function updateStatus(Request $request, Group $group, Task $task): RedirectResponse
    {
        abort_unless((int) $task->group_id === (int) $group->id, 404);

        $user = $request->user();

        if (! $this->isGroupMember($user, $group)) {
            abort(403, __('Anda bukan anggota kelompok ini.'));
        }

        $isOwner = $this->isGroupOwner($user, $group);
        $isAssignee = (int) $task->assigned_to === (int) $user->id;

        if (! $isOwner && ! $isAssignee) {
            abort(403, __('Anggota hanya dapat mengubah status tugas yang ditugaskan kepada dirinya.'));
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['todo', 'in_progress', 'done'])],
        ]);

        DB::transaction(function () use ($group, $task, $user, $validated) {
            $oldStatus = $task->status;
            $newStatus = $validated['status'];

            $task->update([
                'status' => $newStatus,
                'completed_at' => $newStatus === 'done' ? now() : null,
            ]);

            $this->logActivity(
                $group->id,
                $user->id,
                $task->id,
                'status_changed',
                "{$user->name} mengubah status '{$task->title}' dari {$oldStatus} menjadi {$newStatus}."
            );
        });

        return back()->with('status', __('Status tugas berhasil diperbarui.'));
    }

    public function destroy(Request $request, Group $group, Task $task): RedirectResponse
    {
        abort_unless((int) $task->group_id === (int) $group->id, 404);

        $user = $request->user();

        if (! $this->isGroupOwner($user, $group)) {
            abort(403, __('Hanya ketua kelompok yang dapat menghapus tugas kelompok.'));
        }

        DB::transaction(function () use ($group, $task, $user) {
            $title = $task->title;
            $taskId = $task->id;

            $this->logActivity(
                $group->id,
                $user->id,
                null,
                'deleted_task',
                "{$user->name} menghapus tugas kelompok '{$title}' (ID #{$taskId})."
            );

            $task->delete();
        });

        return back()->with('status', __('Tugas kelompok berhasil dihapus.'));
    }
}