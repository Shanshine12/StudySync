<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;

class GroupPolicy
{
    /** Hanya anggota kelompok yang boleh melihat halaman kelompok. */
    public function view(User $user, Group $group): bool
    {
        return $group->members()->whereKey($user->id)->exists();
    }
}
