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
        $basis = Group::where('name', 'Tugas Besar Basis Data')->firstOrFail();

        // Tugas pribadi Shanaa. Deadline relatif ke hari ini supaya demo selalu "hidup":
        // ada yang terlewat, kurang dari 3 jam, kurang dari 24 jam, dan beberapa hari lagi.
        $personal = [
            ['Isi KRS semester depan', 'Akademik', 'medium', 'todo', 1, now()->subHours(5), null],
            ['Kuis Statistika', 'Statistika', 'high', 'todo', 1, now()->addHours(2), null],
            ['Revisi Laporan Basis Data', 'Basis Data', 'high', 'in_progress', 4, now()->addHours(20), null],
            ['Quiz Pemrograman', 'Pemrograman', 'medium', 'todo', 3, now()->addDays(3)->setTime(23, 59), null],
            ['Rangkuman Statistika', 'Statistika', 'low', 'todo', 2, now()->addDays(6)->setTime(23, 59), null],
            // Selesai dalam 7 hari terakhir: mengisi grafik "Keep it going".
            ['Catatan Basis Data', 'Basis Data', 'low', 'done', 1, now()->subHours(3), now()->subHours(3)],
            ['Latihan Soal Statistika', 'Statistika', 'medium', 'done', 2, now()->subDay(), now()->subDay()],
            ['Tugas Algoritma', 'Algoritma', 'low', 'done', 2, now()->subDays(2), now()->subDays(2)],
            ['Rapikan Jadwal Kuliah', 'Akademik', 'low', 'done', 1, now()->subDays(2), now()->subDays(2)],
            ['Baca Materi Laravel', 'Web Programming', 'medium', 'done', 2, now()->subDays(4), now()->subDays(4)],
            ['Review Jurnal', 'Statistika', 'low', 'done', 3, now()->subDays(5), now()->subDays(5)],
            ['Latihan SQL', 'Basis Data', 'medium', 'done', 2, now()->subDays(6), now()->subDays(6)],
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
        // Format: judul, penanggung jawab, prioritas, status, estimasi jam, deadline (hari dari sekarang), selesai pada.
        $group = [
            ['Rancang ERD', 'Shanaa', 'high', 'todo', 3, 4, null],
            ['Wireframe halaman utama', 'Joshua', 'medium', 'todo', 4, 5, null],
            ['Desain logo dan poster', 'Joshua', 'low', 'todo', 4, 6, null],
            ['Siapkan README', 'Owen', 'low', 'todo', 2, 7, null],
            ['Skenario uji dan pencatatan bug', 'Owen', 'medium', 'todo', 3, 5, null],
            ['CRUD tugas pribadi', 'Erlangga', 'high', 'in_progress', 6, 5, null],
            ['Validasi Form Request', 'Erlangga', 'medium', 'todo', 4, 3, null],
            ['Layout dan komponen Blade', 'Joshua', 'medium', 'in_progress', 5, 6, null],
            ['Rekam video demo', 'Diego', 'medium', 'todo', 3, 6, null],
            ['Susun PPT', 'Pandu', 'high', 'in_progress', 4, 4, null],
            ['Latih presentasi', 'Pandu', 'medium', 'todo', 3, 6, null],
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

        // Tugas kelompok kedua: Tugas Besar Basis Data, dibuat oleh ketuanya (Erlangga).
        $basisTasks = [
            ['Rancang skema tabel', 'Erlangga', 'high', 'done', 3, -2, now()->subDays(2)],
            ['Normalisasi sampai 3NF', 'Joshua', 'medium', 'in_progress', 3, 3, null],
            ['Query laporan', 'Shanaa', 'medium', 'todo', 3, 5, null],
            ['Dokumentasi ERD', 'Owen', 'low', 'todo', 2, 6, null],
        ];
        foreach ($basisTasks as [$title, $assignee, $priority, $status, $hours, $dayOffset, $completedAt]) {
            Task::create([
                'created_by' => $u['Erlangga'],
                'group_id' => $basis->id,
                'assigned_to' => $u[$assignee],
                'title' => $title,
                'course_name' => 'Basis Data',
                'priority' => $priority,
                'status' => $status,
                'estimated_hours' => $hours,
                'deadline' => now()->addDays($dayOffset)->setTime(23, 59),
                'completed_at' => $completedAt,
            ]);
        }

        // Komentar pada beberapa tugas.
        $comments = [
            ['CRUD tugas pribadi', 'Shanaa', 'Jangan lupa validasi prioritas dan status ya.'],
            ['CRUD tugas pribadi', 'Erlangga', 'Siap, form request-nya sedang kukerjakan.'],
            ['Rancang ERD', 'Erlangga', 'Tabel activity_logs dan outside_activities sudah masuk ERD ya.'],
            ['Wireframe halaman utama', 'Joshua', 'Draft pertama sudah di Figma, minta feedback dong.'],
            ['Susun PPT', 'Pandu', 'Kerangka slide sudah jadi, tinggal tempel screenshot.'],
        ];
        foreach ($comments as [$taskTitle, $author, $body]) {
            Comment::create(['task_id' => $tasks[$taskTitle]->id, 'user_id' => $u[$author], 'body' => $body]);
        }

        // Riwayat aktivitas kelompok. Kalimatnya memakai format yang sama dengan yang dibuat
        // aplikasi, sehingga ikut diterjemahkan saat bahasa diganti ke English.
        $logs = [
            ['Erlangga', 'CRUD tugas pribadi', "Erlangga mengubah status 'CRUD tugas pribadi' dari todo menjadi in_progress.", now()->subMinutes(10)],
            ['Erlangga', 'CRUD tugas pribadi', "Erlangga berkomentar pada tugas 'CRUD tugas pribadi'.", now()->subMinutes(30)],
            ['Joshua', 'Layout dan komponen Blade', "Joshua mengubah status 'Layout dan komponen Blade' dari todo menjadi in_progress.", now()->subHour()],
            ['Shanaa', 'Susun PPT', "Shanaa membuat tugas kelompok 'Susun PPT'. Ditugaskan ke Pandu.", now()->subHours(3)],
            ['Owen', 'Pembagian paket kerja', "Owen mengubah status 'Pembagian paket kerja' dari in_progress menjadi done.", now()->subDay()],
        ];
        foreach ($logs as [$author, $taskTitle, $description, $at]) {
            ActivityLog::forceCreate([
                'group_id' => $final->id,
                'user_id' => $u[$author],
                'task_id' => $tasks[$taskTitle]->id,
                'action' => 'task_updated',
                'description' => $description,
                'created_at' => $at,
                'updated_at' => $at,
            ]);
        }
    }
}
