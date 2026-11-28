<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Comment;
use App\Models\Group;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $u = User::pluck('id', 'name');
        $final = Group::where('name', 'Final Project Web Programming')->firstOrFail();

        // Tugas pribadi Shanaa.
        $personal = [
            ['Laporan Basis Data', 'Basis Data', 'high', 'in_progress', 4, now()->addDay()->setTime(14, 0), null],
            ['Quiz Pemrograman', 'Pemrograman', 'medium', 'todo', 3, now()->addDays(3)->setTime(23, 59), null],
            ['Rangkuman Statistika', 'Statistika', 'low', 'todo', 2, now()->addDays(6)->setTime(23, 59), null],
            ['Tugas Algoritma', 'Algoritma', 'low', 'done', 2, now()->subDays(2), now()->subDays(2)],
            // Tugas selesai di minggu-minggu sebelumnya, untuk data grafik dan streak.
            ['Latihan SQL', 'Basis Data', 'medium', 'done', 2, now()->subDays(9), now()->subDays(9)],
            ['Review Jurnal', 'Statistika', 'low', 'done', 3, now()->subDays(10), now()->subDays(10)],
            ['Kuis Algoritma', 'Algoritma', 'medium', 'done', 1, now()->subDays(16), now()->subDays(16)],
            ['Makalah Etika', 'Etika Profesi', 'high', 'done', 5, now()->subDays(17), now()->subDays(17)],
        ];

        foreach ($personal as [$title, $course, $priority, $status, $hours, $deadline, $completedAt]) {
            Task::create([
                'created_by' => $u['Shanaa'],
                'assigned_to' => $u['Shanaa'],
                'title' => $title,
                'course_name' => $course,
                'priority' => $priority,
                'status' => $status,
                'estimated_hours' => $hours,
                'deadline' => $deadline,
                'completed_at' => $completedAt,
            ]);
        }

        // Tugas kelompok Final Project, dibuat oleh ketua (Shanaa).
        $group = [
            ['Rancang ERD', 'Shanaa', 'high', 'todo', 3, 4, null],
            ['Wireframe halaman utama', 'Joshua', 'medium', 'todo', 4, 5, null],
            ['Siapkan README', 'Owen', 'low', 'todo', 2, 7, null],
            ['CRUD tugas pribadi', 'Erlangga', 'high', 'in_progress', 6, 5, null],
            ['Layout dan komponen Blade', 'Joshua', 'medium', 'in_progress', 5, 6, null],
            ['Setup repository GitHub', 'Shanaa', 'low', 'done', 1, -3, now()->subDays(3)],
            ['Pembagian paket kerja', 'Owen', 'low', 'done', 1, -2, now()->subDays(2)],
        ];

        $tasks = [];
        foreach ($group as [$title, $assignee, $priority, $status, $hours, $dayOffset, $completedAt]) {
            $tasks[$title] = Task::create([
                'created_by' => $u['Shanaa'],
                'group_id' => $final->id,
                'assigned_to' => $u[$assignee],
                'title' => $title,
                'course_name' => 'Web Programming',
                'priority' => $priority,
                'status' => $status,
                'estimated_hours' => $hours,
                'deadline' => now()->addDays($dayOffset)->setTime(23, 59),
                'completed_at' => $completedAt,
            ]);
        }

        // Komentar pada salah satu tugas.
        Comment::create(['task_id' => $tasks['CRUD tugas pribadi']->id, 'user_id' => $u['Shanaa'], 'body' => 'Jangan lupa validasi prioritas dan status ya.']);
        Comment::create(['task_id' => $tasks['CRUD tugas pribadi']->id, 'user_id' => $u['Erlangga'], 'body' => 'Siap, form request-nya sedang kukerjakan.']);

        // Riwayat aktivitas kelompok (waktu diatur manual agar urutannya rapi).
        $logs = [
            [$u['Erlangga'], 'CRUD tugas pribadi', 'mulai mengerjakan CRUD tugas', now()->subMinutes(10)],
            [$u['Joshua'], 'Layout dan komponen Blade', 'mengubah layout dashboard', now()->subHour()],
            [$u['Owen'], 'Pembagian paket kerja', 'menyelesaikan pembagian paket kerja', now()->subDay()],
        ];
        foreach ($logs as [$userId, $taskTitle, $description, $at]) {
            ActivityLog::forceCreate([
                'group_id' => $final->id,
                'user_id' => $userId,
                'task_id' => $tasks[$taskTitle]->id,
                'action' => 'task_updated',
                'description' => $description,
                'created_at' => $at,
                'updated_at' => $at,
            ]);
        }
    }
}
