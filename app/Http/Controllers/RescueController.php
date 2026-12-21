<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Group;
use App\Models\MemberUnavailability;
use App\Models\Task;
use App\Models\User;
use App\Services\RescueSuggester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RescueController extends Controller
{
    private function isOwner(User $user, Group $group): bool
    {
        return (int) $group->owner_id === (int) $user->id
            || $group->members()->whereKey($user->id)->wherePivot('role', 'owner')->exists();
    }

    public function index(Request $request, Group $group, RescueSuggester $suggester): View
    {
        Gate::authorize('view', $group);

        $isOwner = $this->isOwner($request->user(), $group);
        $members = $group->members()->orderBy('name')->get();
        $absences = $group->unavailabilities()->with('user')->whereDate('end_date', '>=', today())->orderBy('start_date')->get();

        // Usulan hanya dihitung dan ditampilkan untuk ketua.
        $plans = $isOwner
            ? $absences->mapWithKeys(fn (MemberUnavailability $a) => [$a->id => $suggester->suggest($group, $a)])
            : collect();

        return view('groups.rescue', compact('group', 'members', 'absences', 'plans', 'isOwner'));
    }

    public function store(Request $request, Group $group): RedirectResponse
    {
        Gate::authorize('view', $group);
        $user = $request->user();

        $data = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('group_user', 'user_id')->where('group_id', $group->id)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ], [
            'user_id.required' => __('Pilih anggota yang berhalangan.'),
            'user_id.exists' => __('Pilih anggota yang berhalangan.'),
            'start_date.required' => __('Tanggal mulai wajib diisi.'),
            'end_date.required' => __('Tanggal selesai wajib diisi.'),
            'end_date.after_or_equal' => __('Tanggal selesai tidak boleh sebelum tanggal mulai.'),
        ]);

        if (! $this->isOwner($user, $group) && (int) $data['user_id'] !== (int) $user->id) {
            abort(403, __('Anggota hanya dapat menandai dirinya sendiri berhalangan.'));
        }

        $group->unavailabilities()->create($data);

        return back()->with('status', __('Anggota berhasil ditandai berhalangan.'));
    }

    public function accept(Request $request, Group $group, MemberUnavailability $unavailability): RedirectResponse
    {
        abort_unless((int) $unavailability->group_id === (int) $group->id, 404);
        $user = $request->user();

        if (! $this->isOwner($user, $group)) {
            abort(403, __('Hanya ketua kelompok yang dapat memindahkan tugas.'));
        }

        $data = $request->validate([
            'task_id' => ['required', 'integer'],
            'to_user_id' => ['required', 'integer', Rule::exists('group_user', 'user_id')->where('group_id', $group->id)],
        ], [
            'to_user_id.required' => __('Pilih anggota tujuan.'),
            'to_user_id.exists' => __('Pilih anggota tujuan.'),
        ]);

        $task = Task::where('group_id', $group->id)->findOrFail($data['task_id']);

        if ((int) $task->assigned_to !== (int) $unavailability->user_id
            || $task->status === 'done'
            || (int) $data['to_user_id'] === (int) $unavailability->user_id) {
            return back()->withErrors(['task_id' => __('Tugas ini tidak bisa dipindahkan.')]);
        }

        DB::transaction(function () use ($group, $task, $user, $data) {
            $oldName = $task->assignee?->name ?? 'Belum ada';
            $task->update(['assigned_to' => (int) $data['to_user_id']]);
            $task->refresh();

            ActivityLog::create([
                'group_id' => $group->id,
                'user_id' => $user->id,
                'task_id' => $task->id,
                'action' => 'assigned_task',
                'description' => "{$user->name} mengubah penugasan '{$task->title}' dari {$oldName} menjadi {$task->assignee->name}.",
            ]);
        });

        return back()->with('status', __('Tugas berhasil dipindahkan.'));
    }

    public function destroy(Request $request, Group $group, MemberUnavailability $unavailability): RedirectResponse
    {
        abort_unless((int) $unavailability->group_id === (int) $group->id, 404);
        $user = $request->user();

        if (! $this->isOwner($user, $group) && (int) $unavailability->user_id !== (int) $user->id) {
            abort(403, __('Hanya ketua atau yang bersangkutan yang dapat menghapus penandaan ini.'));
        }

        $unavailability->delete();

        return back()->with('status', __('Penandaan berhalangan dihapus.'));
    }
}
