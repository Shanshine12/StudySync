<?php

namespace App\Http\Controllers;

use App\Http\Requests\JoinGroupRequest;
use App\Http\Requests\StoreGroupRequest;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GroupController extends Controller
{
    public function index(Request $request): View
    {
        $groups = $request->user()
            ->groups()
            ->with('members:id,name,avatar_path')
            ->withCount(['members', 'tasks', 'tasks as completed_tasks_count' => fn ($query) => $query->where('status', 'done')])
            ->latest('groups.created_at')
            ->get();

        return view('groups.index', compact('groups'));
    }

    public function create(): View
    {
        return view('groups.create');
    }

    public function store(StoreGroupRequest $request): RedirectResponse
    {
        // Kode undangan dan keanggotaan owner dibuat otomatis oleh model Group.
        $group = Group::create(array_merge($request->validated(), [
            'owner_id' => $request->user()->id,
        ]));

        return redirect()
            ->route('groups.show', $group)
            ->with('status', __('Kelompok berhasil dibuat. Bagikan kode undangannya ke anggota.'));
    }

    public function show(Group $group): View
    {
        Gate::authorize('view', $group);

        $group->load([
            'owner',
            'members' => fn ($query) => $query->orderBy('name'),
            'tasks' => fn ($query) => $query->latest(),
            'tasks.assignee',
            'tasks.comments.user',
            'activityLogs' => fn ($query) => $query->latest(),
            'activityLogs.user',
        ]);

        return view('groups.show', compact('group'));
    }

    public function join(JoinGroupRequest $request): RedirectResponse
    {
        $group = Group::where('invite_code', $request->validated('invite_code'))->first();

        if (! $group) {
            return back()
                ->withErrors(['invite_code' => __('Kode undangan tidak ditemukan. Periksa lagi kodenya.')])
                ->withInput();
        }

        $user = $request->user();

        if ($group->members()->whereKey($user->id)->exists()) {
            return redirect()
                ->route('groups.show', $group)
                ->with('status', __('Kamu sudah menjadi anggota kelompok ini.'));
        }

        $group->members()->attach($user->id, [
            'role' => 'member',
            'joined_at' => now(),
        ]);

        return redirect()
            ->route('groups.show', $group)
            ->with('status', __('Berhasil bergabung ke kelompok.'));
    }
}
