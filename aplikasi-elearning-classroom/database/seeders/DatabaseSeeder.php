<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengajar (2 orang)
        $dosen1 = User::create([
            'name' => 'Budi Santoso, M.Kom.',
            'email' => 'pengajar1@test.com',
            'role' => 'pengajar',
            'password' => Hash::make('password123'),
        ]);

        $dosen2 = User::create([
            'name' => 'Siti Aminah, M.T.',
            'email' => 'pengajar2@test.com',
            'role' => 'pengajar',
            'password' => Hash::make('password123'),
        ]);

        // 2. Akun Murid (3 orang)
        $murid1 = User::create([
            'name' => 'Andi Pratama',
            'email' => 'murid1@test.com',
            'role' => 'murid',
            'password' => Hash::make('password123'),
        ]);

        $murid2 = User::create([
            'name' => 'Nadia Putri',
            'email' => 'murid2@test.com',
            'role' => 'murid',
            'password' => Hash::make('password123'),
        ]);

        $murid3 = User::create([
            'name' => 'Rizky Ramadhan',
            'email' => 'murid3@test.com',
            'role' => 'murid',
            'password' => Hash::make('password123'),
        ]);

        // 3. Data Kelas (Kode dibuat statis agar mudah dihafal saat testing)
        $kelasPaw = Classroom::create([
            'user_id' => $dosen1->id,
            'name' => 'Pemrograman Aplikasi Web (PAW)',
            'description' => 'Mata kuliah pengembangan aplikasi web full-stack menggunakan framework MVC.',
            'class_code' => 'PAW101',
        ]);

        $kelasBasisData = Classroom::create([
            'user_id' => $dosen1->id,
            'name' => 'Sistem Basis Data Lanjut',
            'description' => 'Perancangan skema relasional, indexing, dan optimasi query SQL.',
            'class_code' => 'SBD202',
        ]);

        $kelasJarkom = Classroom::create([
            'user_id' => $dosen2->id,
            'name' => 'Jaringan Komputer',
            'description' => 'Konsep protokol TCP/IP, subnetting, dan administrasi server.',
            'class_code' => 'JAR303',
        ]);

        // 4. Daftarkan Murid ke Kelas
        // murid1 & murid2 masuk ke kelas PAW; murid3 belum masuk (bisa dipakai tes fitur Join Kode "PAW101")
        $kelasPaw->students()->attach([$murid1->id, $murid2->id]);
        $kelasBasisData->students()->attach([$murid1->id]);
        $kelasJarkom->students()->attach([$murid2->id, $murid3->id]);

        // 5. Materi & Tugas di Kelas PAW
        Material::create([
            'classroom_id' => $kelasPaw->id,
            'title' => 'Modul 1: Arsitektur MVC pada Laravel',
            'content' => 'Pelajari pemisahan tanggung jawab antara Model, View, dan Controller serta cara kerja routing.',
            'type' => 'materi',
            'link_url' => 'https://laravel.com/docs',
        ]);

        $tugasCrud = Material::create([
            'classroom_id' => $kelasPaw->id,
            'title' => 'Tugas 1: Implementasi CRUD & Autentikasi',
            'content' => 'Buat aplikasi web sederhana yang menerapkan operasi Create, Read, Update, dan Delete. Kumpulkan link repository GitHub.',
            'type' => 'tugas',
            'link_url' => 'https://github.com',
            'deadline' => now()->addDays(7),
        ]);

        // 6. Contoh Pengumpulan Tugas dari Murid 1
        Submission::create([
            'material_id' => $tugasCrud->id,
            'user_id' => $murid1->id,
            'answer_link' => 'https://github.com/username/project-crud-laravel',
            'notes' => 'Sudah selesai beserta fitur login dan validasi form, Pak.',
        ]);
    }
}