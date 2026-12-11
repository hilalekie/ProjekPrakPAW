# Aplikasi Platform E-Learning (Classroom)

Aplikasi web platform pembelajaran daring (*e-learning*) berbasis arsitektur **MVC (Model-View-Controller)** menggunakan **Laravel 12** dan **MySQL**. Aplikasi ini mendukung sistem autentikasi multi-peran (**Pengajar** dan **Murid**) serta operasi CRUD lengkap untuk manajemen kelas, materi, tugas, pengumpulan jawaban, dan daftar siswa.

---

## Fitur Utama

1. **Autentikasi & Manajemen Peran (`pengajar` & `murid`)**
   * Registrasi dan login menggunakan Laravel Breeze dengan pemilihan peran pengguna.
   * Proteksi akses rute berbasis middleware khusus peran (`CheckRole`).
2. **Manajemen Kelas (CRUD)**
   * **Pengajar:** Membuat kelas baru (otomatis menghasilkan kode kelas unik 6 karakter), melihat daftar kelas yang diampu, mengubah informasi kelas, dan menghapus kelas.
   * **Murid:** Bergabung ke dalam kelas menggunakan kode kelas 6 karakter dan melihat daftar kelas yang diikuti.
3. **Manajemen Materi & Tugas (CRUD)**
   * **Pengajar:** Membuat, mengubah, dan menghapus postingan dengan tipe `materi` maupun `tugas` (dilengkapi lampiran tautan dan tenggat waktu).
   * **Murid:** Mengakses materi pembelajaran serta mengumpulkan, memperbarui, atau membatalkan pengumpulan tautan jawaban tugas (`submissions`).
4. **Manajemen Daftar Siswa**
   * Pengajar dan murid dapat melihat daftar anggota kelas.
   * Pengajar dapat mengeluarkan siswa dari kelas, dan murid dapat keluar (*unenroll*) dari kelas secara mandiri.

---

## Prasyarat Sistem

Pastikan lingkungan pengembangan lokal memiliki komponen berikut:
* **PHP** ^8.2 (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json` aktif)
* **Composer** ^2.x
* **Node.js** ^18.x & **NPM**
* **MySQL / MariaDB** (misalnya melalui Laragon atau XAMPP)

---

## Cara Menjalankan Project di Lokal

1. **Clone atau Pull Repository**
   ```bash
   git clone <URL_REPOSITORY_GITHUB>
   cd ProjekPrakPAW/aplikasi-elearning-classroom
   ```

2. **Install Dependensi PHP & JavaScript**
   Jalankan perintah berikut untuk mengunduh seluruh paket backend (`vendor/`) dan frontend (`node_modules/`):
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment (`.env`)**
   Salin file `.env.example` menjadi `.env`, lalu buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database MySQL**
   Buat database kosong baru bernama `db_elearning` di MySQL (via HeidiSQL atau phpMyAdmin), kemudian sesuaikan bagian database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_elearning
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Catatan: Jika ingin menggunakan SQLite tanpa MySQL, biarkan `DB_CONNECTION=sqlite` dan langsung lanjut ke langkah ke-5).*

5. **Jalankan Migrasi & Data Dummy (`DatabaseSeeder`)**
   ```bash
   php artisan migrate:fresh --seed
   ```
   *(Catatan: Jalankan kembali perintah ini kapan saja jika ingin mereset database ke kondisi data dummy awal).*

6. **Build Aset Frontend & Jalankan Server Lokal**
   ```bash
   npm run build
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## Akun Uji Coba (Hasil Seeder)

Seluruh akun dummy berikut menggunakan password yang sama: **`password123`**

| Peran | Nama | Email | Keterangan Data Awal |
| :--- | :--- | :--- | :--- |
| **Pengajar** | Budi Santoso, M.Kom. | `pengajar1@test.com` | Mengampu kelas **PAW101** dan **SBD202** (memiliki materi, tugas, dan pengumpulan dari murid1). |
| **Pengajar** | Siti Aminah, M.T. | `pengajar2@test.com` | Mengampu kelas **JAR303**. |
| **Murid** | Andi Pratama | `murid1@test.com` | Terdaftar di **PAW101** & **SBD202**; sudah mengumpulkan tugas di **PAW101**. |
| **Murid** | Nadia Putri | `murid2@test.com` | Terdaftar di **PAW101** & **JAR303**; belum mengumpulkan tugas di **PAW101**. |
| **Murid** | Rizky Ramadhan | `murid3@test.com` | Terdaftar di **JAR303**; dapat digunakan untuk menguji fitur gabung kelas dengan kode **`PAW101`**. |

---

## Arsitektur Backend & Struktur Database

### 1. Skema Tabel Database
* **`users`**: Menyimpan data pengguna beserta kolom `role` (`enum: 'pengajar', 'murid'`).
* **`classrooms`**: Menyimpan data kelas (`user_id` sebagai pengajar, `name`, `description`, `class_code` 6 karakter unik).
* **`classroom_user`**: Tabel *pivot* relasi *Many-to-Many* antara kelas dan murid yang terdaftar.
* **`materials`**: Menyimpan konten kelas (`classroom_id`, `title`, `content`, `type` [`materi` | `tugas`], `link_url`, `deadline`).
* **`submissions`**: Menyimpan pengumpulan jawaban tugas oleh murid (`material_id`, `user_id`, `answer_link`, `notes`).

### 2. Struktur File Utama Backend
* **Models (`app/Models/`)**: `User.php`, `Classroom.php`, `Material.php`, `Submission.php` (seluruh relasi Eloquent dan `$fillable` telah dikonfigurasi).
* **Controllers (`app/Http/Controllers/`)**:
  * `Auth/RegisteredUserController.php`: Menangani registrasi dengan penyimpanan peran (`role`).
  * `ClassroomController.php`: Mengelola CRUD kelas, pembuatan kode kelas acak, proses *join* kelas (`join`), dan manajemen anggota (`removeStudent`).
  * `MaterialController.php`: Mengelola CRUD materi dan tugas di dalam kelas.
  * `SubmissionController.php`: Mengelola pengumpulan, pembaruan, dan pembatalan jawaban tugas murid.
* **Middleware (`app/Http/Middleware/CheckRole.php`)**: Terdaftar dengan alias `'role'` di `bootstrap/app.php` untuk membatasi akses rute berdasarkan peran pengguna.
* **Seeder (`database/seeders/DatabaseSeeder.php`)**: Menyediakan data awal pengguna, kelas, materi, tugas, dan pengumpulan jawaban.

---

## Daftar Route & Panduan Integrasi Frontend

Seluruh rute di bawah ini berada di dalam grup middleware `auth` (`routes/web.php`):

| Method | URI | Nama Route | Role | Parameter Input (`name`) & Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/dashboard` | `dashboard` | Semua | Mengarahkan otomatis ke `/classrooms` |
| `GET` | `/classrooms` | `classrooms.index` | Semua | Halaman daftar kelas (`resources/views/classrooms/index.blade.php`) |
| `POST` | `/classrooms` | `classrooms.store` | Pengajar | Membuat kelas baru (`name`, `description`) |
| `GET` | `/classrooms/{classroom}` | `classrooms.show` | Anggota | Halaman detail kelas (`resources/views/classrooms/show.blade.php`) |
| `PUT` | `/classrooms/{classroom}` | `classrooms.update` | Pengajar | Memperbarui data kelas (`name`, `description`) |
| `DELETE` | `/classrooms/{classroom}` | `classrooms.destroy` | Pengajar | Menghapus kelas |
| `POST` | `/classrooms/join` | `classrooms.join` | Murid | Bergabung ke kelas (`class_code` 6 karakter) |
| `DELETE` | `/classrooms/{classroom}/students/{user}` | `classrooms.students.remove` | Pengajar / Diri Sendiri | Mengeluarkan siswa atau keluar dari kelas |
| `POST` | `/classrooms/{classroom}/materials` | `classrooms.materials.store` | Pengajar | Menambah materi/tugas (`title`, `content`, `type`, `link_url`, `deadline`) |
| `PUT` | `/materials/{material}` | `materials.update` | Pengajar | Mengubah materi/tugas (`title`, `content`, `type`, `link_url`, `deadline`) |
| `DELETE` | `/materials/{material}` | `materials.destroy` | Pengajar | Menghapus materi/tugas |
| `POST` | `/materials/{material}/submissions` | `submissions.store` | Murid | Mengumpulkan/memperbarui tugas (`answer_link`, `notes`) |
| `DELETE` | `/submissions/{submission}` | `submissions.destroy` | Murid | Membatalkan pengumpulan tugas |
| `GET` | `/profile` | `profile.edit` | Semua | Halaman edit profil pengguna (bawaan Laravel Breeze) |
| `PATCH` | `/profile` | `profile.update` | Semua | Memperbarui nama/email profil |
| `DELETE` | `/profile` | `profile.destroy` | Semua | Menghapus akun pengguna |

### Catatan untuk Pengembangan Frontend (`resources/views/`)
* **Variabel di `classrooms/index.blade.php`:** Mengirimkan koleksi `$classrooms` (pada role `murid`, relasi `$classroom->teacher` sudah di-*eager load*).
* **Variabel di `classrooms/show.blade.php`:** Mengirimkan model `$classroom` lengkap dengan relasi `$classroom->teacher`, `$classroom->students`, serta `$classroom->materials` (beserta `$material->submissions` dan `$sub->student`).
* **Pengembangan UI/UX:** Dapat langsung dilakukan pada file Blade di folder `resources/views/classrooms/` dan `resources/views/auth/` menggunakan Tailwind CSS (bawaan Laravel Breeze) maupun Bootstrap tanpa perlu mengubah logika di dalam Controller.