<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Group extends Model
{
    protected $fillable = ['name', 'course_name', 'invite_code', 'owner_id'];

    protected static function booted(): void
    {
        // Buat kode undangan otomatis jika belum diisi.
        static::creating(function (Group $group) {
            if (empty($group->invite_code)) {
                $group->invite_code = static::generateInviteCode();
            }
        });

        // Pembuat kelompok otomatis menjadi anggota dengan peran owner.
        static::created(function (Group $group) {
            $group->members()->attach($group->owner_id, [
                'role' => 'owner',
                'joined_at' => now(),
            ]);
        });
    }

    public static function generateInviteCode(): string
    {
        // Karakter yang mudah tertukar (O, 0, I, 1) sengaja dihilangkan.
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $suffix = '';
            for ($i = 0; $i < 4; $i++) {
                $suffix .= $chars[random_int(0, strlen($chars) - 1)];
            }
            $code = 'SYNC-' . $suffix;
        } while (static::where('invite_code', $code)->exists());

        return $code;
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('role', 'joined_at');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function unavailabilities(): HasMany
    {
        return $this->hasMany(MemberUnavailability::class);
    }
}
