<x-app-layout title="Profil Saya">
        <div x-data="{
            openResetAvatarModal: false,
            openDeleteAccountModal: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }}
         }"
         class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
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
            @elseif (session('status') === 'avatar-deleted')
                <div class="px-4 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                    Foto profil berhasil direset ke avatar default.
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

                    @if ($user->avatar)
                        <div class="mb-4">
                            <button type="button" @click="openResetAvatarModal = true"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <span>Reset Foto Profil</span>
                            </button>
                        </div>
                    @endif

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

                <!-- Kartu Zona Berbahaya: Hapus Akun -->
                <div class="bg-white border border-red-200 rounded-2xl p-6 sm:p-8 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-bold text-red-700">Hapus Akun Permanen</h3>
                            <p class="text-xs text-slate-500 mt-1 max-w-xl">
                                Setelah akun dihapus, seluruh data profil, keanggotaan kelas, materi, dan riwayat pengumpulan tugas Anda akan dihapus secara permanen dan tidak dapat dipulihkan.
                            </p>
                        </div>

                        <button type="button" @click="openDeleteAccountModal = true"
                                class="px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl shadow-sm shrink-0 transition">
                            Hapus Akun
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- POP-UP MODAL: Konfirmasi Reset Foto Profil -->
        @if ($user->avatar)
            <div x-show="openResetAvatarModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
                <div @click.away="openResetAvatarModal = false"
                     class="bg-white border border-slate-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Reset Foto Profil?</h3>
                            <p class="text-xs text-slate-500">Kembali ke avatar inisial nama</p>
                        </div>
                    </div>

                    <p class="text-xs text-slate-600 leading-relaxed mb-5">
                        Foto profil Anda saat ini akan dihapus dan tampilan profil di navbar maupun ruang kelas akan kembali menggunakan inisial nama.
                    </p>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="openResetAvatarModal = false"
                                class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                            Batal
                        </button>
                        <form method="POST" action="{{ route('profile.avatar.destroy') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl transition">
                                Ya, Reset Foto
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        <!-- POP-UP MODAL: Konfirmasi Hapus Akun -->
        <div x-show="openDeleteAccountModal" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
            <div @click.away="openDeleteAccountModal = false"
                 class="bg-white border border-slate-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Yakin Ingin Menghapus Akun?</h3>
                        <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                    Tindakan ini bersifat permanen. Masukkan kata sandi Anda saat ini untuk mengonfirmasi penghapusan akun **KelasKita**.
                </p>

                <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4">
                    @csrf
                    @method('DELETE')

                    <div>
                        <label for="delete_account_password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Kata Sandi Saat Ini
                        </label>
                        <input id="delete_account_password" type="password" name="password" required
                               placeholder="Masukkan kata sandi Anda"
                               class="w-full rounded-xl border-slate-200 text-sm focus:border-red-500 focus:ring-red-500">
                        @error('password', 'userDeletion')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openDeleteAccountModal = false"
                                class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl transition">
                            Ya, Hapus Akun Permanen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>