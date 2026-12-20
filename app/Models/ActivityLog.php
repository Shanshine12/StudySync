<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = ['group_id', 'user_id', 'task_id', 'action', 'description'];

    /**
     * Deskripsi disimpan sebagai teks Indonesia saat kejadian. Untuk bahasa lain,
     * pola yang dikenal diterjemahkan saat ditampilkan; selain itu teks asli dipakai.
     */
    public function getLocalizedDescriptionAttribute(): ?string
    {
        $text = (string) $this->description;

        if ($text === '' || app()->getLocale() === 'id') {
            return $this->description;
        }

        $status = fn (string $s) => ['todo' => __('Belum mulai'), 'in_progress' => __('Dikerjakan'), 'done' => __('Selesai')][$s] ?? $s;
        $none = fn (string $s) => $s === 'Belum ada' ? __('Belum ada') : $s;

        if (preg_match("/^(.+?) membuat tugas kelompok '(.+?)'\.(?: Ditugaskan ke (.+)\.)?$/us", $text, $m)) {
            $out = __(":user membuat tugas kelompok ':title'.", ['user' => $m[1], 'title' => $m[2]]);

            return isset($m[3]) ? $out.__(' Ditugaskan ke :assignee.', ['assignee' => $m[3]]) : $out;
        }

        if (preg_match("/^(.+?) mengubah penugasan '(.+)' dari (.+) menjadi (.+)\.$/us", $text, $m)) {
            return __(":user mengubah penugasan ':title' dari :old menjadi :new.", [
                'user' => $m[1], 'title' => $m[2], 'old' => $none($m[3]), 'new' => $none($m[4]),
            ]);
        }

        if (preg_match("/^(.+?) mengubah status '(.+)' dari (\w+) menjadi (\w+)\.$/us", $text, $m)) {
            return __(":user mengubah status ':title' dari :old menjadi :new.", [
                'user' => $m[1], 'title' => $m[2], 'old' => $status($m[3]), 'new' => $status($m[4]),
            ]);
        }

        if (preg_match("/^(.+?) menghapus tugas kelompok '(.+)' \(ID #(\d+)\)\.$/us", $text, $m)) {
            return __(":user menghapus tugas kelompok ':title' (ID #:id).", ['user' => $m[1], 'title' => $m[2], 'id' => $m[3]]);
        }

        if (preg_match("/^(.+?) berkomentar pada tugas '(.+)'\.$/us", $text, $m)) {
            return __(":user berkomentar pada tugas ':title'.", ['user' => $m[1], 'title' => $m[2]]);
        }

        return $this->description;
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
