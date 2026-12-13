<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Pengajar & Murid dengan email pengajar1, murid1, dst. (@kampus.ac.id)
        $dosen1Data = [
            'name' => 'Dr. Budi Santoso, M.Kom.',
            'password' => Hash::make('password123'),
            'role' => 'pengajar',
            'email_verified_at' => now(),
        ];
        if (Schema::hasColumn('users', 'avatar')) {
            $dosen1Data['avatar'] = null;
        }
        $dosen1 = User::updateOrCreate(['email' => 'pengajar1@kampus.ac.id'], $dosen1Data);

        $dosen2Data = [
            'name' => 'Siti Rahmawati, S.T., M.T.',
            'password' => Hash::make('password123'),
            'role' => 'pengajar',
            'email_verified_at' => now(),
        ];
        if (Schema::hasColumn('users', 'avatar')) {
            $dosen2Data['avatar'] = null;
        }
        $dosen2 = User::updateOrCreate(['email' => 'pengajar2@kampus.ac.id'], $dosen2Data);

        $murid1 = User::updateOrCreate(
            ['email' => 'murid1@kampus.ac.id'],
            [
                'name' => 'Andi Pratama',
                'password' => Hash::make('password123'),
                'role' => 'murid',
                'email_verified_at' => now(),
            ]
        );

        $murid2 = User::updateOrCreate(
            ['email' => 'murid2@kampus.ac.id'],
            [
                'name' => 'Fayza Nabila',
                'password' => Hash::make('password123'),
                'role' => 'murid',
                'email_verified_at' => now(),
            ]
        );

        $murid3 = User::updateOrCreate(
            ['email' => 'murid3@kampus.ac.id'],
            [
                'name' => 'Rohim Hidayat',
                'password' => Hash::make('password123'),
                'role' => 'murid',
                'email_verified_at' => now(),
            ]
        );

        // Deteksi otomatis nama kolom kode kelas & pengajar di tabel classrooms
        $codeCol = Schema::hasColumn('classrooms', 'class_code') ? 'class_code' : 'code';
        $teacherCol = Schema::hasColumn('classrooms', 'teacher_id') ? 'teacher_id' : 'user_id';

        // 2. Ruang Kelas (banner_color menggunakan class lengkap Tailwind CSS)
        $kelasPawData = [
            $teacherCol => $dosen1->id,
            'name' => 'Pemrograman Aplikasi Web (PAW)',
            'description' => 'Mata kuliah membahas pengembangan aplikasi web modern menggunakan arsitektur MVC, Laravel 12, Tailwind CSS, dan Alpine.js.',
            $codeCol => 'PAW202',
        ];
        if (Schema::hasColumn('classrooms', 'banner_color')) {
            $kelasPawData['banner_color'] = 'bg-blue-600';
        }
        if (Schema::hasColumn('classrooms', 'subject')) {
            $kelasPawData['subject'] = 'Teknologi Informasi';
        }
        if (Schema::hasColumn('classrooms', 'room')) {
            $kelasPawData['room'] = 'Lab Komputer G1.3';
        }
        $kelasPaw = Classroom::updateOrCreate([$codeCol => 'PAW202'], $kelasPawData);

        $kelasSbdData = [
            $teacherCol => $dosen1->id,
            'name' => 'Sistem Basis Data Lanjut',
            'description' => 'Perancangan skema relasional, optimasi query SQL, transaksi ACID, serta integrasi basis data pada sistem berskala besar.',
            $codeCol => 'SBD202',
        ];
        if (Schema::hasColumn('classrooms', 'banner_color')) {
            $kelasSbdData['banner_color'] = 'bg-indigo-600';
        }
        if (Schema::hasColumn('classrooms', 'subject')) {
            $kelasSbdData['subject'] = 'Basis Data';
        }
        if (Schema::hasColumn('classrooms', 'room')) {
            $kelasSbdData['room'] = 'Ruang F3.2';
        }
        $kelasSbd = Classroom::updateOrCreate([$codeCol => 'SBD202'], $kelasSbdData);

        $kelasKriptografiData = [
            $teacherCol => $dosen2->id,
            'name' => 'Keamanan Informasi & Kriptografi',
            'description' => 'Implementasi algoritma enkripsi klasik dan modern, manajemen kunci publik, serta pengamanan autentikasi aplikasi web.',
            $codeCol => 'KIP202',
        ];
        if (Schema::hasColumn('classrooms', 'banner_color')) {
            $kelasKriptografiData['banner_color'] = 'bg-emerald-600';
        }
        if (Schema::hasColumn('classrooms', 'subject')) {
            $kelasKriptografiData['subject'] = 'Keamanan Siber';
        }
        if (Schema::hasColumn('classrooms', 'room')) {
            $kelasKriptografiData['room'] = 'Lab Jaringan F2.4';
        }
        $kelasKriptografi = Classroom::updateOrCreate([$codeCol => 'KIP202'], $kelasKriptografiData);

        // 3. Daftarkan Murid ke Kelas
        $kelasPaw->students()->syncWithoutDetaching([$murid1->id, $murid2->id, $murid3->id]);
        $kelasSbd->students()->syncWithoutDetaching([$murid1->id, $murid2->id]);
        $kelasKriptografi->students()->syncWithoutDetaching([$murid1->id, $murid3->id]);

        // 4. Materi & Tugas
        $hasTasksTable = Schema::hasTable('tasks');

        if ($hasTasksTable) {
            Material::updateOrCreate(
                ['classroom_id' => $kelasPaw->id, 'title' => 'Modul 1: Arsitektur MVC pada Laravel 12'],
                ['content' => 'Pelajari pemisahan tanggung jawab antara Model, View (Blade), dan Controller beserta siklus hidup HTTP Request pada Laravel 12.']
            );
            Material::updateOrCreate(
                ['classroom_id' => $kelasPaw->id, 'title' => 'Modul 2: Antarmuka Responsif dengan Tailwind CSS & Alpine.js'],
                ['content' => 'Panduan membangun komponen interaktif ringan seperti modal, drawer navigasi, dan validasi form tanpa reload halaman.']
            );
            Material::updateOrCreate(
                ['classroom_id' => $kelasSbd->id, 'title' => 'Pertemuan 1: Normalisasi Tabel & Indexing'],
                ['content' => 'Studi kasus perancangan ERD dari 1NF hingga 3NF serta strategi pemilihan indeks B-Tree untuk mempercepat pencarian.']
            );

            $tugas1 = DB::table('tasks')->where('classroom_id', $kelasPaw->id)->where('title', 'Tugas 1: Implementasi CRUD & Autentikasi Multi-Role')->first();
            if (!$tugas1) {
                DB::table('tasks')->insert(array_filter([
                    'classroom_id' => $kelasPaw->id,
                    'title' => 'Tugas 1: Implementasi CRUD & Autentikasi Multi-Role',
                    'description' => 'Bangun fitur manajemen kelas beserta pemisahan hak akses pengajar dan murid, lalu kumpulkan tautan repositori GitHub atau laporan PDF.',
                    'due_date' => now()->addDays(5)->setTime(23, 59),
                    'max_score' => Schema::hasColumn('tasks', 'max_score') ? 100 : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], fn ($v) => !is_null($v)));
            }

            $tugas2 = DB::table('tasks')->where('classroom_id', $kelasPaw->id)->where('title', 'Tugas 2: Penyempurnaan UI Responsif & Validasi Form')->first();
            if (!$tugas2) {
                $t2Id = DB::table('tasks')->insertGetId(array_filter([
                    'classroom_id' => $kelasPaw->id,
                    'title' => 'Tugas 2: Penyempurnaan UI Responsif & Validasi Form',
                    'description' => 'Pastikan seluruh halaman dasbor dan modal pengumpulan tugas berjalan mulus pada ukuran layar mobile maupun desktop.',
                    'due_date' => now()->subDays(2)->setTime(23, 59),
                    'max_score' => Schema::hasColumn('tasks', 'max_score') ? 100 : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], fn ($v) => !is_null($v)));
            } else {
                $t2Id = $tugas2->id;
            }

            $taskFk = Schema::hasColumn('submissions', 'task_id') ? 'task_id' : 'material_id';
            $studentFk = Schema::hasColumn('submissions', 'student_id') ? 'student_id' : 'user_id';

            $sub1 = [
                $taskFk => $t2Id,
                $studentFk => $murid1->id,
            ];
            if (Schema::hasColumn('submissions', 'notes')) {
                $sub1['notes'] = 'Berikut tautan repositori proyek dan dokumentasi pengujian responsif: https://github.com/kampus-paw/kelaskita-submission';
            }
            if (Schema::hasColumn('submissions', 'content')) {
                $sub1['content'] = 'Berikut tautan repositori proyek dan dokumentasi pengujian responsif: https://github.com/kampus-paw/kelaskita-submission';
            }
            if (Schema::hasColumn('submissions', 'score')) {
                $sub1['score'] = 95;
            }
            if (Schema::hasColumn('submissions', 'grade')) {
                $sub1['grade'] = 95;
            }
            if (Schema::hasColumn('submissions', 'feedback')) {
                $sub1['feedback'] = 'Struktur kode sangat rapi, validasi form berjalan baik, dan dikumpulkan sebelum tenggat.';
            }
            if (Schema::hasColumn('submissions', 'submitted_at')) {
                $sub1['submitted_at'] = now()->subDays(3);
            }
            Submission::updateOrCreate([$taskFk => $t2Id, $studentFk => $murid1->id], $sub1);
        } else {
            $mat1 = [
                'classroom_id' => $kelasPaw->id,
                'title' => 'Modul 1: Arsitektur MVC pada Laravel 12',
                'content' => 'Pelajari pemisahan tanggung jawab antara Model, View (Blade), dan Controller beserta siklus hidup HTTP Request pada Laravel 12.',
            ];
            if (Schema::hasColumn('materials', 'type')) {
                $mat1['type'] = 'materi';
            }
            Material::updateOrCreate(['classroom_id' => $kelasPaw->id, 'title' => $mat1['title']], $mat1);

            $mat2 = [
                'classroom_id' => $kelasSbd->id,
                'title' => 'Pertemuan 1: Normalisasi Tabel & Indexing',
                'content' => 'Studi kasus perancangan ERD dari 1NF hingga 3NF serta strategi pemilihan indeks B-Tree untuk mempercepat pencarian.',
            ];
            if (Schema::hasColumn('materials', 'type')) {
                $mat2['type'] = 'materi';
            }
            Material::updateOrCreate(['classroom_id' => $kelasSbd->id, 'title' => $mat2['title']], $mat2);

            $tgs1 = [
                'classroom_id' => $kelasPaw->id,
                'title' => 'Tugas 1: Implementasi CRUD & Autentikasi Multi-Role',
                'content' => 'Bangun fitur manajemen kelas beserta pemisahan hak akses pengajar dan murid, lalu kumpulkan tautan repositori GitHub atau laporan PDF.',
            ];
            if (Schema::hasColumn('materials', 'type')) {
                $tgs1['type'] = 'tugas';
            }
            if (Schema::hasColumn('materials', 'deadline')) {
                $tgs1['deadline'] = now()->addDays(5)->setTime(23, 59);
            }
            if (Schema::hasColumn('materials', 'due_date')) {
                $tgs1['due_date'] = now()->addDays(5)->setTime(23, 59);
            }
            if (Schema::hasColumn('materials', 'max_score')) {
                $tgs1['max_score'] = 100;
            }
            Material::updateOrCreate(['classroom_id' => $kelasPaw->id, 'title' => $tgs1['title']], $tgs1);

            $tgs2 = [
                'classroom_id' => $kelasPaw->id,
                'title' => 'Tugas 2: Penyempurnaan UI Responsif & Validasi Form',
                'content' => 'Pastikan seluruh halaman dasbor dan modal pengumpulan tugas berjalan mulus pada ukuran layar mobile maupun desktop.',
            ];
            if (Schema::hasColumn('materials', 'type')) {
                $tgs2['type'] = 'tugas';
            }
            if (Schema::hasColumn('materials', 'deadline')) {
                $tgs2['deadline'] = now()->subDays(2)->setTime(23, 59);
            }
            if (Schema::hasColumn('materials', 'due_date')) {
                $tgs2['due_date'] = now()->subDays(2)->setTime(23, 59);
            }
            if (Schema::hasColumn('materials', 'max_score')) {
                $tgs2['max_score'] = 100;
            }
            $tugas2Model = Material::updateOrCreate(['classroom_id' => $kelasPaw->id, 'title' => $tgs2['title']], $tgs2);

            $studentFk = Schema::hasColumn('submissions', 'student_id') ? 'student_id' : 'user_id';
            $subData = [
                'material_id' => $tugas2Model->id,
                $studentFk => $murid1->id,
            ];
            if (Schema::hasColumn('submissions', 'notes')) {
                $subData['notes'] = 'Berikut tautan repositori proyek dan dokumentasi pengujian responsif: https://github.com/kampus-paw/kelaskita-submission';
            }
            if (Schema::hasColumn('submissions', 'answer_text')) {
                $subData['answer_text'] = 'Berikut tautan repositori proyek dan dokumentasi pengujian responsif: https://github.com/kampus-paw/kelaskita-submission';
            }
            if (Schema::hasColumn('submissions', 'score')) {
                $subData['score'] = 95;
            }
            if (Schema::hasColumn('submissions', 'grade')) {
                $subData['grade'] = 95;
            }
            if (Schema::hasColumn('submissions', 'feedback')) {
                $subData['feedback'] = 'Struktur kode sangat rapi, validasi form berjalan baik, dan dikumpulkan sebelum tenggat.';
            }
            if (Schema::hasColumn('submissions', 'submitted_at')) {
                $subData['submitted_at'] = now()->subDays(3);
            }
            Submission::updateOrCreate(['material_id' => $tugas2Model->id, $studentFk => $murid1->id], $subData);
        }
    }
}