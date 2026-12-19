<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Task extends Model
{
    protected $fillable = [
        'created_by', 'group_id', 'assigned_to', 'title', 'description',
        'course_name', 'priority', 'status', 'estimated_hours', 'deadline', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'estimated_hours' => 'decimal:2',
            'deadline' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->where(fn ($q) => $q->where('assigned_to', $user->id)
            ->orWhere(fn ($q) => $q->whereNull('group_id')->where('created_by', $user->id)));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        return $term === '' ? $query : $query->where(fn ($q) => $q
            ->where('title', 'like', "%{$term}%")
            ->orWhere('course_name', 'like', "%{$term}%"));
    }

    public function scopeOfStatus(Builder $query, ?string $status): Builder
    {
        return match ($status) {
            'active' => $query->where('status', '!=', 'done'),
            'done' => $query->where('status', 'done'),
            default => $query,
        };
    }
}
