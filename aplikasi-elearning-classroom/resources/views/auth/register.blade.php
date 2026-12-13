<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun — KelasKita</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Favicon Logo KelasKita -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-900">
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
    <!-- Panel Kiri: Hero -->
    <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-blue-900 via-blue-700 to-blue-600 p-12 text-white relative overflow-hidden">
        <div class="flex items-center gap-3 z-10">
            <div class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
            </div>
            <span class="text-xl font-bold tracking-tight">KelasKita</span>
        </div>

        <div class="my-auto max-w-md z-10">
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6 mb-8">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-3 w-32 bg-white/40 rounded"></div>
                    <span class="px-2.5 py-0.5 text-xs bg-white text-blue-700 font-semibold rounded-full">Aktif</span>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="h-14 bg-white/15 rounded-xl"></div>
                    <div class="h-14 bg-white/15 rounded-xl"></div>
                    <div class="h-14 bg-white/15 rounded-xl"></div>
                </div>
            </div>
            <h1 class="text-4xl font-bold leading-tight mb-4">Kolaborasi akademik yang rapi dan terstruktur.</h1>
            <p class="text-blue-100 text-base">Ruang belajar digital terpadu untuk pengajar dan mahasiswa.</p>
        </div>

        <div class="flex justify-between text-xs text-blue-200 z-10">
            <span>© 2026 KelasKita - Platform Pembelajaran Akademik</span>
            <span>v1.0</span>
        </div>
    </div>

    <!-- Panel Kanan: Form Daftar -->
    <div class="flex items-center justify-center p-6 sm:p-12 bg-white">
        <div class="w-full max-w-md border border-slate-200 rounded-2xl p-7 shadow-sm bg-white">
            <!-- Tab Switch Daftar / Masuk -->
            <div class="grid grid-cols-2 bg-slate-100 p-1 rounded-xl mb-6 text-sm font-semibold">
                <span class="text-center py-2 rounded-lg bg-white text-slate-900 shadow-sm">Daftar</span>
                <a href="{{ route('login') }}" class="text-center py-2 rounded-lg text-slate-500 hover:text-slate-800 transition">Masuk</a>
            </div>

            <h2 class="text-2xl font-bold text-slate-900">Buat Akun Baru</h2>
            <p class="text-sm text-slate-500 mt-1 mb-6">Lengkapi data Anda untuk bergabung ke ruang kelas digital.</p>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Contoh: Nadia Kusuma"
                           class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nadia@kampus.ac.id"
                           class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Pilihan Peran Pengguna -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Peran Pengguna</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="murid" class="peer sr-only" {{ old('role', 'murid') === 'murid' ? 'checked' : '' }}>
                            <div class="p-3.5 rounded-xl border border-slate-200 peer-checked:border-blue-600 peer-checked:bg-blue-50/50 transition">
                                <p class="text-xs font-bold text-slate-900">Murid / Mahasiswa</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Ikuti kelas & kumpulkan tugas</p>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="pengajar" class="peer sr-only" {{ old('role') === 'pengajar' ? 'checked' : '' }}>
                            <div class="p-3.5 rounded-xl border border-slate-200 peer-checked:border-blue-600 peer-checked:bg-blue-50/50 transition">
                                <p class="text-xs font-bold text-slate-900">Pengajar / Dosen</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Buat kelas & nilai tugas</p>
                            </div>
                        </label>
                    </div>
                    @error('role') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                        <input type="password" name="password" required placeholder="Minimal 8 karakter"
                               class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi"
                               class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
                @error('password') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

                <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-sm transition">
                    Daftar Sekarang
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>