<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Group;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskCommentController extends Controller
{
    public function store(Request $request, Group $group, Task $task): RedirectResponse
    {
        abort_unless((int) $task->group_id === (int) $group->id, 404);

        $user = $request->user();

        $isMember = (int) $group->owner_id === (int) $user->id
            || DB::table('group_user')
                ->where('group_id', $group->id)
                ->where('user_id', $user->id)
                ->exists();

        if (! $isMember) {
            abort(403, __('Hanya anggota kelompok yang dapat berkomentar.'));
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($group, $task, $user, $validated) {
            $task->comments()->create([
                'user_id' => $user->id,
                'body' => $validated['body'],
            ]);

            ActivityLog::create([
                'group_id' => $group->id,
                'user_id' => $user->id,
                'task_id' => $task->id,
                'action' => 'commented',
                'description' => "{$user->name} berkomentar pada tugas '{$task->title}'.",
            ]);
        });

        return back()->with('status', __('Komentar berhasil ditambahkan.'));
    }
}