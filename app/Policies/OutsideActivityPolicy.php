<?php

namespace App\Policies;

use App\Models\OutsideActivity;
use App\Models\User;

class OutsideActivityPolicy
{
    /** Hanya pemilik kegiatan yang boleh menghapus. */
    public function delete(User $user, OutsideActivity $activity): bool
    {
        return (int) $activity->user_id === (int) $user->id;
    }
}