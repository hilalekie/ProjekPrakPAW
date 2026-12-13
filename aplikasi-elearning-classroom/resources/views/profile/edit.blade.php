<x-app-layout title="Profil Saya">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Tombol Kembali di Sudut Kiri Atas -->
        <div class="mb-5">
            <a href="{{ route('classrooms.index') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-sm transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Daftar Kelas</span>
            </a>
        </div>

        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Profil Akademik Saya</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola foto profil, identitas akademik, dan keamanan akun KelasKita Anda.</p>
            </div>

            @if (session('status') === 'profile-updated')
                <div class="px-4 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                    Perubahan profil berhasil disimpan.
                </div>
            @elseif (session('status') === 'password-updated')
                <div class="px-4 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                    Kata sandi berhasil diperbarui.
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Kolom Kiri: Ringkasan Identitas & Gelar -->
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm text-center">
                    <div class="relative inline-block mb-4">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}"
                                 class="w-24 h-24 rounded-full object-cover border-4 border-blue-50 mx-auto shadow-sm">
                        @else
                            <div class="w-24 h-24 rounded-full {{ $user->role === 'pengajar' ? 'bg-blue-600' : 'bg-emerald-600' }} text-white font-bold text-2xl flex items-center justify-center uppercase mx-auto shadow-sm">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                        @endif
                    </div>

                    <h2 class="text-lg font-bold text-slate-900">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $user->email }}</p>

                    <div class="mt-3 flex justify-center gap-2 flex-wrap">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $user->role === 'pengajar' ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700' }}">
                            {{ $user->role === 'pengajar' ? 'Pengajar / Dosen' : 'Murid / Mahasiswa' }}
                        </span>
                        @if ($user->identity_number)
                            <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 font-mono text-xs font-semibold">
                                {{ $user->identity_number }}
                            </span>
                        @endif
                    </div>

                    <div class="mt-5 pt-5 border-t border-slate-100 text-left space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Program Studi</span>
                            <span class="font-semibold text-slate-700">{{ $user->prodi ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Jenjang</span>
                            <span class="font-semibold text-slate-700">{{ $user->jenjang ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Fakultas</span>
                            <span class="font-semibold text-slate-700">{{ $user->fakultas ?: '-' }}</span>
                        </div>
                    </div>
                </div>

                @if ($user->role === 'murid')
                    @php $stats =$user->punctuality_stats; @endphp
                    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Gelar Ketepatan Waktu</p>
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl border text-sm font-bold {{ $stats['badge_color'] }}">
                            <span>{{ $stats['title'] }}</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-3">
                            Ketepatan pengumpulan tugas: <strong class="text-slate-800">{{ $stats['rate'] }}%</strong>
                            ({{ $stats['on_time'] }} dari {{$stats['total'] }} tugas tepat waktu).
                        </p>
                    </div>
                @endif
            </div>

            <!-- Kolom Kanan: Form Edit Data Profil & Password -->
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
                    <h3 class="text-base font-bold text-slate-900 mb-1">Informasi Pribadi & Akademik</h3>
                    <p class="text-xs text-slate-500 mb-6">Perbarui foto profil dan detail institusi Anda agar mudah dikenali di dalam kelas.</p>

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Foto Profil (JPG/PNG, Maks 2MB)</label>
                            <input type="file" name="avatar" accept="image/*"
                                   class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            @error('avatar') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    {{ $user->role === 'pengajar' ? 'NIP / NIDN' : 'NIM / NIS' }}
                                </label>
                                <input type="text" name="identity_number" value="{{ old('identity_number', $user->identity_number) }}"
                                       placeholder="{{ $user->role === 'pengajar' ? 'Contoh: 198805122015041001' : 'Contoh: 235150700111027' }}"
                                       class="w-full rounded-xl border-slate-200 text-sm font-mono focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jurusan / Program Studi</label>
                                <input type="text" name="prodi" value="{{ old('prodi', $user->prodi) }}"
                                       placeholder="Contoh: Teknologi Informasi"
                                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenjang</label>
                                <select name="jenjang" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">-- Pilih Jenjang --</option>
                                    @foreach (['S1', 'D4', 'D3', 'S2', 'S3', 'SMA/SMK'] as $lvl)
                                        <option value="{{ $lvl }}" {{ old('jenjang', $user->jenjang) === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Fakultas / Institusi</label>
                                <input type="text" name="fakultas" value="{{ old('fakultas', $user->fakultas) }}"
                                       placeholder="Contoh: Fakultas Ilmu Komputer"
                                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                                Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
                    <h3 class="text-base font-bold text-slate-900 mb-1">Perbarui Kata Sandi</h3>
                    <p class="text-xs text-slate-500 mb-6">Gunakan kata sandi minimal 8 karakter untuk menjaga keamanan akun.</p>

                    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" required
                                   class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('current_password', 'updatePassword') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                                <input type="password" name="password" required
                                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('password', 'updatePassword') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                                <input type="password" name="password_confirmation" required
                                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition">
                                Ubah Kata Sandi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>