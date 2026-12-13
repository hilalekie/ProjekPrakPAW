# KelasKita — Platform E-Learning & Manajemen Kelas Akademik

**KelasKita** adalah aplikasi web manajemen pembelajaran (*Learning Management System*) berbasis arsitektur **Model-View-Controller (MVC)** yang dibangun menggunakan **Laravel 12**, **Tailwind CSS**, dan **Alpine.js**. Aplikasi ini dirancang untuk memfasilitasi kolaborasi akademik antara **Pengajar** dan **Murid** secara terstruktur, mulai dari distribusi materi, pengumuman kelas, pengumpulan tugas berbasis tautan maupun berkas, penilaian, hingga pelacakan progres belajar.

---

## Informasi Kelompok & Mata Kuliah
- **Mata Kuliah:** Pengembangan Aplikasi Web (PAW) — Kelas A
- **Program Studi:** S1 Teknologi Informasi, Fakultas Ilmu Komputer, Universitas Brawijaya (2026)
- **Tim Pengembang (Kelompok 9):**
  - **Hillan Tazidi Tsalits** (`235150700111027` — `HTT`)
  - **Hilal Immawan S. Ekie** (`245150707111060` — `HISE`)

---

## Fitur Utama

### 1. Autentikasi Multi-Peran & Profil Akademik
- **Registrasi & Login Berbasis Peran:** Mendukung pemilihan peran **Pengajar / Dosen** (`pengajar`) dan **Murid / Mahasiswa** (`murid`) dengan proteksi rute menggunakan middleware khusus `CheckRole`.
- **Profil Akademik & Foto Profil:** Pengguna dapat memperbarui foto profil (*avatar*), nomor identitas (**NIM/NIS** untuk murid atau **NIP/NIDN** untuk pengajar), Program Studi, Jenjang, dan Fakultas.

### 2. Fitur Khusus Pengajar
- **Manajemen Ruang Kelas:** Membuat kelas baru melalui pop-up modal dengan generator otomatis **kode kelas unik 6 karakter**, pengaturan jadwal perkuliahan, ruangan/platform, dan pilihan warna tema *banner* kelas.
- **Kolaborasi Tim Pengajar (*Co-Teacher*):** Pengajar utama dapat mengundang rekan pengajar lain ke dalam kelas untuk berkolaborasi mengelola materi dan menilai tugas mahasiswa.
- **Distribusi Konten Kelas:** Memublikasikan tiga jenis postingan melalui pop-up modal: **Materi**, **Tugas** (dilengkapi batas waktu/*deadline*), dan **Pengumuman**.
- **Penilaian & Umpan Balik Privat:** Memeriksa tautan atau mengunduh berkas jawaban tugas mahasiswa, memberikan nilai skala `0–100`, memantau status ketepatan waktu (*Tepat Waktu* / *Terlambat*), serta berdiskusi secara privat pada masing-masing pengumpulan tugas.

### 3. Fitur Khusus Murid
- **Dasbor Interaktif & Filter Kelas:** Dilengkapi panel navigasi samping (*collapsible*), pencarian nama kelas, filter status (*Semua*, *Ada Tugas*, *Selesai*), ringkasan statistik kelas & tugas, panel **Tenggat Mendatang** (urut *ascending* dengan penanda otomatis jika terlambat), serta **Pembaruan Terbaru**.
- **Gabung Kelas & Privasi Anggota:** Bergabung ke kelas menggunakan kode kelas 6 karakter (kode kelas dan alamat email antar-mahasiswa disembunyikan di ruang kelas demi privasi).
- **Progress Bar Penyelesaian Kelas:** Melacak persentase penyelesaian materi, pengumuman (*Tandai Selesai*), dan tugas yang telah dikumpulkan pada setiap kelas.
- **Pengumpulan Tugas Fleksibel & Gamifikasi Gelar:** Mengumpulkan atau memperbarui jawaban tugas melalui pop-up modal dengan pilihan **Tautan URL** maupun **Upload File / Arsip Folder (`.ZIP`/`.PDF`/`.DOCX`)**, lengkap dengan sistem **Gelar Ketepatan Waktu** dinamis (*Sang Penakluk Deadline*, *Pejuang Konsisten*, *Pengejar Waktu*).
- **Komentar Privat Tugas:** Ruang komunikasi timbal balik khusus antara murid pemilik jawaban dan pengajar kelas.

---

## Teknologi yang Digunakan

| Komponen | Teknologi / Versi | Kegunaan |
| :--- | :--- | :--- |
| **Backend Framework** | PHP 8.2 & Laravel 12 | Routing, arsitektur MVC, Eloquent ORM, validasi form, storage file, dan middleware otorisasi. |
| **Autentikasi** | Laravel Breeze | Manajemen sesi login, registrasi multi-peran, dan pembaruan kata sandi. |
| **Frontend & UI** | Blade, Tailwind CSS, Alpine.js | Antarmuka responsif, komponen pop-up modal interaktif, panel collapsible, dan toast notifikasi. |
| **Asset Bundler** | Vite | Kompilasi dan bundling aset CSS serta JavaScript produksi. |
| **Database** | MySQL | Penyimpanan data relasional (`users`, `classrooms`, `classroom_user`, `materials`, `material_user`, `submissions`, `comments`). |

---

## Panduan Instalasi & Menjalankan Proyek

1. **Clone Repository & Masuk ke Direktori Proyek**
   ```bash
   git clone https://github.com/hillan17/ProjekPrakPAW.git
   cd ProjekPrakPAW/aplikasi-elearning-classroom
   ```

2. **Instal Dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment & Kunci Aplikasi**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan pengaturan database MySQL pada file `.env`:
   ```env
   APP_NAME="KelasKita"
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_elearning
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan Migrasi Database, Seeder & Storage Link**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. **Kompilasi Aset Frontend & Jalankan Server Lokal**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

---

## Akun Uji Coba (*Database Seeder*)

## 🧪 Akun Uji Bawaan (Database Seeder)

Setelah menjalankan perintah `php artisan migrate:fresh --seed`, Anda dapat langsung masuk ke aplikasi menggunakan akun uji berikut:

| Peran | Nama Lengkap | Email | Password | Kelas Terdaftar / Diampu |
| :--- | :--- | :--- | :--- | :--- |
| **Pengajar** | Dr. Budi Santoso, M.Kom. | `pengajar1@kampus.ac.id` | `password123` | Pemrograman Aplikasi Web (`PAW202`), Sistem Basis Data Lanjut (`SBD202`) |
| **Pengajar** | Siti Rahmawati, S.T., M.T. | `pengajar2@kampus.ac.id` | `password123` | Keamanan Informasi & Kriptografi (`KIP202`) |
| **Murid** | Andi Pratama | `murid1@kampus.ac.id` | `password123` | `PAW202`, `SBD202`, `KIP202` |
| **Murid** | Fayza Nabila | `murid2@kampus.ac.id` | `password123` | `PAW202`, `SBD202` |
| **Murid** | Rohim Hidayat | `murid3@kampus.ac.id` | `password123` | `PAW202`, `KIP202` |