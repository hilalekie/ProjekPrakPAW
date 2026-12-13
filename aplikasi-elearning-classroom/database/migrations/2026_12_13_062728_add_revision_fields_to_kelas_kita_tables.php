<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom profil lengkap & foto profil pada tabel users
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('email');
            $table->string('identity_number')->nullable()->after('role'); // NIM / NIS / NIP
            $table->string('prodi')->nullable()->after('identity_number');
            $table->string('jenjang')->nullable()->after('prodi'); // S1, D4, SMA, dll.
            $table->string('fakultas')->nullable()->after('jenjang');
        });

        // 2. Tambah jadwal, ruangan, dan warna banner pada tabel classrooms
        Schema::table('classrooms', function (Blueprint $table) {
            $table->string('schedule')->nullable()->after('description'); // Contoh: Senin, 08:00 - 10:30 WIB
            $table->string('room')->nullable()->after('schedule'); // Contoh: Ruang G1.2 / Zoom
            $table->string('banner_color')->default('bg-blue-600')->after('class_code');
        });

        // 3. Tambah peran kolaborator pada pivot classroom_user (student atau co_teacher)
        Schema::table('classroom_user', function (Blueprint $table) {
            $table->string('role')->default('student')->after('user_id');
        });

        // 4. Ubah kolom type pada materials agar mendukung 'pengumuman'
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE materials MODIFY COLUMN type ENUM('materi', 'tugas', 'pengumuman') NOT NULL DEFAULT 'materi'");
        }

        // 5. Tabel pivot pelacakan materi/pengumuman yang sudah dibaca/selesai oleh murid
        Schema::create('material_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('completed_at')->useCurrent();
            $table->unique(['material_id', 'user_id']);
        });

        // 6. Tambah upload file, nilai, dan ketepatan waktu pada tabel submissions
        Schema::table('submissions', function (Blueprint $table) {
            $table->string('answer_link')->nullable()->change();
            $table->string('file_path')->nullable()->after('answer_link');
            $table->string('original_filename')->nullable()->after('file_path');
            $table->integer('grade')->nullable()->after('notes');
            $table->boolean('is_on_time')->default(true)->after('grade');
            $table->timestamp('submitted_at')->nullable()->after('is_on_time');
        });

        // 7. Tabel komentar timbal balik antara murid & pengajar
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('submission_id')->nullable()->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
        Schema::dropIfExists('material_user');

        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'original_filename', 'grade', 'is_on_time', 'submitted_at']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE materials MODIFY COLUMN type ENUM('materi', 'tugas') NOT NULL DEFAULT 'materi'");
        }

        Schema::table('classroom_user', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('classrooms', function (Blueprint $table) {
            $table->dropColumn(['schedule', 'room', 'banner_color']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar', 'identity_number', 'prodi', 'jenjang', 'fakultas']);
        });
    }
};