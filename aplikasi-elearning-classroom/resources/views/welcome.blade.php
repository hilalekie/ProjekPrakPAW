<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KelasKita — Platform E-Learning & Ruang Kelas Digital</title>

    <!-- Favicon Logo KelasKita -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-blue-600 selection:text-white">

    <!-- NAVBAR RESPONSIF -->
    <header x-data="{ mobileMenu: false }" class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand Logo -->
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                    </div>
                    <span class="font-bold text-lg text-slate-900 tracking-tight">KelasKita</span>
                </a>

                <!-- Menu Tengah (Desktop) -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                    <a href="#tentang" class="hover:text-blue-600 transition">Tentang</a>
                    <a href="#fitur" class="hover:text-blue-600 transition">Fitur Utama</a>
                    <a href="#peran" class="hover:text-blue-600 transition">Untuk Pengajar & Murid</a>
                    <a href="#cara-kerja" class="hover:text-blue-600 transition">Cara Kerja</a>
                </nav>

                <!-- Tombol Autentikasi (Desktop) -->
                <div class="hidden sm:flex items-center gap-3">
                    @auth
                        <a href="{{ route('classrooms.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                            <span>Buka Dasbor Kelas</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-blue-600 transition">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                                Daftar Gratis
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- Tombol Hamburger (Mobile) -->
                <div class="flex items-center sm:hidden">
                    <button type="button" @click="mobileMenu = !mobileMenu" aria-label="Menu"
                            class="p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileMenu" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Dropdown Menu Mobile -->
        <div x-show="mobileMenu" x-cloak class="sm:hidden bg-white border-t border-slate-200 px-4 pt-3 pb-5 space-y-3">
            <div class="space-y-1 text-sm font-medium">
                <a href="#tentang" @click="mobileMenu = false" class="block px-3 py-2 rounded-xl text-slate-700 hover:bg-slate-50">Tentang</a>
                <a href="#fitur" @click="mobileMenu = false" class="block px-3 py-2 rounded-xl text-slate-700 hover:bg-slate-50">Fitur Utama</a>
                <a href="#peran" @click="mobileMenu = false" class="block px-3 py-2 rounded-xl text-slate-700 hover:bg-slate-50">Pengajar & Murid</a>
                <a href="#cara-kerja" @click="mobileMenu = false" class="block px-3 py-2 rounded-xl text-slate-700 hover:bg-slate-50">Cara Kerja</a>
            </div>
            <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                @auth
                    <a href="{{ route('classrooms.index') }}"
                       class="w-full text-center px-4 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-xl">
                        Buka Dasbor Kelas
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="w-full text-center px-4 py-2.5 border border-slate-200 text-slate-700 text-sm font-semibold rounded-xl">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="w-full text-center px-4 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-xl">
                            Daftar Sekarang
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section id="tentang" class="relative overflow-hidden pt-12 pb-16 sm:pt-20 sm:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Kolom Kiri: Deskripsi Utama -->
                <div class="lg:col-span-6 space-y-6 text-center lg:text-left">

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Kelola Materi, Tugas, dan Progres Belajar dalam <span class="text-blue-600">Satu Ruang Kelas</span>.
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        <strong>KelasKita</strong> membantu pengajar dan murid terhubung secara terstruktur—mulai dari berbagi modul pembelajaran, distribusi tugas dengan tenggat waktu otomatis, hingga pemantauan ketepatan pengumpulan tugas secara real-time.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 pt-2">
                        @auth
                            <a href="{{ route('classrooms.index') }}"
                               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                                <span>Masuk ke Dasbor Saya</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                                <span>Mulai Belajar Sekarang</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                            <a href="{{ route('login') }}"
                               class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-semibold rounded-xl shadow-sm transition">
                                Sudah Punya Akun? Masuk
                            </a>
                        @endauth
                    </div>

                    <!-- Highlight Ringkas -->
                    <div class="pt-4 flex flex-wrap items-center justify-center lg:justify-start gap-6 text-xs font-medium text-slate-500">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Gabung Kelas via Kode Unik</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Lencana Ketepatan Waktu</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Responsif di Semua Perangkat</span>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Preview UI Dasbor KelasKita -->
                <div class="lg:col-span-6">
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-xl space-y-5">
                        <!-- Top Bar Mockup -->
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-red-400"></span>
                                <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                                <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                                <span class="ml-2 text-xs font-semibold text-slate-400">Dasbor KelasKita</span>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold">Semester Aktif</span>
                        </div>

                        <!-- Kartu Statistik Mini -->
                        <div class="grid grid-cols-3 gap-3">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                                <p class="text-[11px] font-medium text-slate-500">Kelas Aktif</p>
                                <p class="text-xl font-bold text-slate-900 mt-1">4</p>
                            </div>
                            <div class="p-3.5 rounded-xl bg-amber-50/60 border border-amber-200/80">
                                <p class="text-[11px] font-medium text-amber-700">Tugas Menunggu</p>
                                <p class="text-xl font-bold text-amber-800 mt-1">1</p>
                            </div>
                            <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-200/80">
                                <p class="text-[11px] font-medium text-emerald-700">Tepat Waktu</p>
                                <p class="text-xl font-bold text-emerald-800 mt-1">100%</p>
                            </div>
                        </div>

                        <!-- Kartu Mata Kuliah Preview -->
                        <div class="rounded-xl border border-slate-200 overflow-hidden">
                            <div class="bg-blue-600 px-4 py-3 flex items-center justify-between text-white">
                                <span class="text-xs font-semibold bg-white/20 px-2.5 py-0.5 rounded-md">Kode: PAW2026</span>
                                <span class="text-xs font-medium">1 Tugas Aktif</span>
                            </div>
                            <div class="p-4 bg-white space-y-3">
                                <div>
                                    <h3 class="font-bold text-slate-900 text-sm sm:text-base">Pemrograman Aplikasi Web</h3>
                                    <p class="text-xs text-slate-500">Dosen Pengampu • Fakultas Ilmu Komputer</p>
                                </div>
                                <div>
                                    <div class="flex justify-between text-xs font-semibold text-slate-600 mb-1">
                                        <span>Progres Materi & Tugas</span>
                                        <span class="text-blue-600">80%</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="w-4/5 h-full bg-blue-600 rounded-full"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FITUR UTAMA -->
    <section id="fitur" class="py-16 sm:py-20 bg-white border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Fitur Unggulan</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-2">Dirancang untuk Efisiensi Pembelajaran</h2>
                <p class="text-sm sm:text-base text-slate-500 mt-3">
                    Seluruh kebutuhan administrasi perkuliahan maupun kelas daring diringkas dalam antarmuka yang intuitif dan cepat diakses.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Fitur 1 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 transition">
                    <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Manajemen Ruang Kelas</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Pengajar dapat membuat kelas baru dengan kode undangan otomatis dan kustomisasi banner, sementara murid cukup memasukkan kode kelas untuk bergabung.
                    </p>
                </div>

                <!-- Fitur 2 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 transition">
                    <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Distribusi Materi & Lampiran</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Bagikan modul perkuliahan, slide presentasi, atau pengumuman penting lengkap dengan lampiran berkas yang dapat langsung diunduh oleh seluruh anggota kelas.
                    </p>
                </div>

                <!-- Fitur 3 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 transition">
                    <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Pengumpulan & Penilaian Tugas</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Dilengkapi batas waktu (*deadline*), deteksi status tepat waktu atau terlambat secara otomatis, serta pemberian nilai dan umpan balik langsung dari pengajar.
                    </p>
                </div>

                <!-- Fitur 4 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 transition">
                    <div class="w-11 h-11 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Gelar Ketepatan Waktu</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Sistem menghitung rasio kedisiplinan pengumpulan tugas murid secara otomatis dan menampilkan lencana capaian langsung pada dasbor profil.
                    </p>
                </div>

                <!-- Fitur 5 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 transition">
                    <div class="w-11 h-11 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Filter & Pencarian Cepat</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Temukan mata kuliah maupun status tugas (<em>Semua</em>, <em>Ada Tugas</em>, atau <em>Selesai</em>) dalam hitungan detik melalui bilah pencarian real-time.
                    </p>
                </div>

                <!-- Fitur 6 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 transition">
                    <div class="w-11 h-11 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Kontrol Akun & Keamanan</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Pemisahan hak akses berbasis peran (Pengajar & Murid), pengelolaan foto profil fleksibel, pembaruan kata sandi, serta perlindungan data akun.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- DUA PERAN UTAMA: PENGAJAR & MURID -->
    <section id="peran" class="py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Ekosistem Terintegrasi</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-2">Dirancang Khusus untuk Pengajar dan Murid</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Kartu Pengajar -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-blue-100 text-blue-700 text-xs font-bold mb-4">
                        <span>Peran Pengajar</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Kendali Penuh atas Kelas & Evaluasi</h3>
                    <p class="text-sm text-slate-600 mt-2 mb-6">
                        Fokus pada penyampaian materi sementara sistem membantu mengorganisasi pengumpulan tugas dan rekap peserta kelas.
                    </p>
                    <ul class="space-y-3 text-sm text-slate-700">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Buat kelas tanpa batas dengan kode gabung unik yang mudah dibagikan.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Publikasikan materi ajar maupun penugasan dengan tenggat waktu fleksibel.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Periksa berkas jawaban murid dan berikan nilai beserta catatan evaluasi.</span>
                        </li>
                    </ul>
                </div>

                <!-- Kartu Murid -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-emerald-100 text-emerald-700 text-xs font-bold mb-4">
                        <span>Peran Murid</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Pantau Tenggat & Bangun Rekam Jejak</h3>
                    <p class="text-sm text-slate-600 mt-2 mb-6">
                        Tidak ada lagi tugas yang terlewat berkat pengingat tenggat mendatang dan indikator progres pada setiap mata kuliah.
                    </p>
                    <ul class="space-y-3 text-sm text-slate-700">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Gabung ke berbagai kelas aktif cukup dengan satu kali input kode kelas.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Unggah tugas berbentuk dokumen, arsip kode, maupun tautan jawaban.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Kumpulkan tugas tepat waktu untuk meningkatkan skor <em>Gelar Ketepatan</em>.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- CARA KERJA (3 LANGKAH) -->
    <section id="cara-kerja" class="py-16 sm:py-20 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Alur Penggunaan</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-2">Mulai dalam 3 Langkah Sederhana</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white font-bold text-lg flex items-center justify-center mx-auto mb-4 shadow-sm">
                        1
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Buat Akun & Pilih Peran</h3>
                    <p class="text-sm text-slate-600 mt-2">
                        Daftarkan akun baru dalam hitungan detik dan tentukan peran Anda sebagai <strong>Pengajar</strong> atau <strong>Murid</strong>.
                    </p>
                </div>

                <div class="text-center p-6">
                    <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white font-bold text-lg flex items-center justify-center mx-auto mb-4 shadow-sm">
                        2
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Buat atau Gabung Kelas</h3>
                    <p class="text-sm text-slate-600 mt-2">
                        Pengajar membuat ruang kelas dan membagikan kode undangan; murid bergabung ke kelas menggunakan kode tersebut.
                    </p>
                </div>

                <div class="text-center p-6">
                    <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white font-bold text-lg flex items-center justify-center mx-auto mb-4 shadow-sm">
                        3
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Kelola Materi & Tugas</h3>
                    <p class="text-sm text-slate-600 mt-2">
                        Akses materi pembelajaran, serahkan tugas sebelum tenggat berakhir, dan pantau hasil penilaian secara langsung.
                    </p>
                </div>
            </div>

            <!-- CTA Banner Bawah -->
            <div class="mt-12 rounded-2xl bg-blue-600 px-6 py-10 sm:px-12 sm:py-12 text-center text-white shadow-lg">
                <h2 class="text-2xl sm:text-3xl font-bold">Siap Memulai Pembelajaran Lebih Teratur?</h2>
                <p class="text-sm sm:text-base text-blue-100 mt-2 max-w-xl mx-auto">
                    Akses ruang kelas digital Anda sekarang dan kelola seluruh aktivitas akademik dengan lebih mudah bersama KelasKita.
                </p>
                <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                    @auth
                        <a href="{{ route('classrooms.index') }}"
                           class="w-full sm:w-auto px-6 py-3 bg-white text-blue-600 hover:bg-blue-50 text-sm font-bold rounded-xl shadow-sm transition">
                            Ke Dasbor Kelas
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="w-full sm:w-auto px-6 py-3 bg-white text-blue-600 hover:bg-blue-50 text-sm font-bold rounded-xl shadow-sm transition">
                            Daftar Akun Baru
                        </a>
                        <a href="{{ route('login') }}"
                           class="w-full sm:w-auto px-6 py-3 bg-blue-700 hover:bg-blue-800 text-white border border-blue-500 text-sm font-semibold rounded-xl transition">
                            Masuk ke Akun
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-blue-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                </div>
                <span class="font-bold text-sm text-slate-900">KelasKita</span>
                <span class="text-xs text-slate-400">• Platform E-Learning & Ruang Kelas Digital</span>
            </div>

            <p class="text-xs text-slate-500 text-center sm:text-right">
                &copy; {{ date('Y') }} KelasKita. Dikembangkan dengan Laravel & Tailwind CSS.
            </p>
        </div>
    </footer>

</body>
</html>