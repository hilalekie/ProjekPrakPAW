<x-app-layout title="Dasbor Kelas">
    <div x-data="{
            sidebarOpen: false,
            isDesktop: window.matchMedia('(min-width: 1024px)').matches,
            openCreateModal: false,
            openJoinModal: false,
            init() {
                this.sidebarOpen = false;
                const mq = window.matchMedia('(min-width: 1024px)');
                mq.addEventListener('change', (e) => {
                    this.isDesktop = e.matches;
                    this.sidebarOpen = false;
                });
            }
         }"
         @keydown.escape.window="sidebarOpen = false"
         class="min-h-[calc(100vh-4rem)] flex relative bg-slate-50">

        <!-- Penangkap Klik Luar Panel (Semua Layar): Transparan di Desktop, Gelap di Mobile -->
        <div x-show="sidebarOpen" x-cloak
             @click="sidebarOpen = false"
             @touchstart.passive="sidebarOpen = false"
             :class="isDesktop ? 'bg-transparent' : 'bg-slate-900/40 backdrop-blur-[1px]'"
             style="top: 4rem; z-index: 40;"
             class="fixed inset-x-0 bottom-0 cursor-pointer"></div>

        <!-- Sidebar Kiri: Dorong Layout ke Kanan di Desktop, Overlay di Mobile -->
        <aside x-show="sidebarOpen" x-cloak
               :style="isDesktop
                   ? 'width: 16rem; min-height: calc(100vh - 4rem); position: relative; z-index: 50;'
                   : 'position: fixed; top: 4rem; left: 0; width: 16rem; height: calc(100vh - 4rem); z-index: 50;'"
               class="bg-white border-r border-slate-200 shrink-0 flex flex-col justify-between p-4 overflow-y-auto shadow-xl lg:shadow-none">
            <div class="space-y-6">
                <!-- Header Panel dengan Tombol Silang (X) -->
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Menu Navigasi</span>
                    <button type="button"
                            @click="sidebarOpen = false"
                            aria-label="Tutup Panel Kiri"
                            class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <!-- Menu Utama -->
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Menu Utama</p>
                    <a href="{{ route('classrooms.index') }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold {{ !request('filter') || request('filter') === 'semua' ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dasbor Kelas
                        </span>
                    </a>

                    @if (Auth::user()->role === 'murid')
                        <a href="{{ route('classrooms.index', ['filter' => 'ada_tugas']) }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium {{ request('filter') === 'ada_tugas' ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                Daftar Tugas
                            </span>
                            @if(($pendingTasksCount ?? 0) > 0)
                                <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-amber-100 text-amber-800">{{ $pendingTasksCount }}</span>
                            @endif
                        </a>
                    @endif
                </div>

                <!-- Pintasan Mata Kuliah Aktif -->
                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">
                        {{ Auth::user()->role === 'pengajar' ? 'Kelas Diampu' : 'Mata Kuliah Aktif' }}
                    </p>
                    <div class="space-y-1">
                        @php $sidebarList = Auth::user()->role === 'murid' ? ($allStudentClassrooms ?? $classrooms) : $classrooms; @endphp
                        @forelse ($sidebarList as $item)
                            <a href="{{ route('classrooms.show', $item) }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-slate-700 hover:bg-slate-50 truncate">
                                <span class="w-2 h-2 rounded-full shrink-0 {{ $item->banner_color ?? 'bg-blue-600' }}"></span>
                                <span class="truncate">{{ $item->name }}</span>
                            </a>
                        @empty
                            <p class="px-3 text-xs text-slate-400">Belum ada kelas aktif</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Kartu Informasi Gelar Ketepatan Waktu (Pengganti Profil di Panel Kiri) -->
            <div class="pt-4 border-t border-slate-100">
                @if (Auth::user()->role === 'murid' && isset($punctuality))
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Gelar Ketepatan</span>
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-slate-900">{{ $punctuality['title'] }}</p>
                        <div class="mt-2 flex items-center justify-between text-[11px] text-slate-500">
                            <span>Tepat Waktu</span>
                            <span class="font-bold text-slate-800">{{ $punctuality['rate'] }}% ({{ $punctuality['on_time'] }}/{{ $punctuality['total'] }})</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden mt-1.5">
                            <div class="h-full bg-blue-600 rounded-full" :style="{ width: {{ (int) $punctuality['rate'] }} + '%' }"></div>
                        </div>
                    </div>
                @else
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Status Akun</p>
                        <p class="text-xs font-bold text-slate-900 mt-1">Pengajar Aktif</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Mengelola {{ $classrooms->count() }} ruang kelas</p>
                    </div>
                @endif
            </div>
        </aside>

        <!-- Konten Utama -->
        <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <!-- Top Toolbar: Tombol Toggle Panel Kiri, Search Bar & Tombol Aksi -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-3 flex-1 max-w-lg">
                    <button type="button"
                            @click.stop="sidebarOpen = !sidebarOpen"
                            title="Buka/Tutup Panel Samping"
                            class="inline-flex items-center justify-center p-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 shrink-0 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h16"/>
                        </svg>
                    </button>

                    <form method="GET" action="{{ route('classrooms.index') }}" class="relative flex-1">
                        @if(request('filter'))
                            <input type="hidden" name="filter" value="{{ request('filter') }}">
                        @endif
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama kelas..."
                               class="w-full pl-9 pr-4 py-2 rounded-xl border-slate-200 bg-white text-sm focus:border-blue-500 focus:ring-blue-500">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </form>
                </div>

                <div class="shrink-0">
                    @if (Auth::user()->role === 'pengajar')
                        <button type="button" @click="openCreateModal = true"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Buat Kelas Baru</span>
                        </button>
                    @else
                        <button type="button" @click="openJoinModal = true"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Gabung Kelas</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Notifikasi -->
            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <!-- Sapaan & Filter Pill -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Selamat datang, {{ explode(' ', Auth::user()->name)[0] }}</h1>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ Auth::user()->role === 'pengajar'
                            ? 'Kelola ruang kelas, distribusi materi, penugasan, dan evaluasi mahasiswa.'
                            : 'Pantau seluruh mata kuliah aktif, progres materi, dan tenggat pengumpulan tugas.' }}
                    </p>
                </div>

                @if (Auth::user()->role === 'murid')
                    <div class="flex items-center gap-2 flex-wrap">
                        <a href="{{ route('classrooms.index', ['filter' => 'semua', 'search' => $search]) }}"
                           class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ ($filter ?? 'semua') === 'semua' ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                            Semua ({{ $totalActiveClasses ?? 0 }})
                        </a>
                        <a href="{{ route('classrooms.index', ['filter' => 'ada_tugas', 'search' => $search]) }}"
                           class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ ($filter ?? '') === 'ada_tugas' ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                            Ada Tugas ({{ $pendingTasksCount ?? 0 }})
                        </a>
                        <a href="{{ route('classrooms.index', ['filter' => 'selesai', 'search' => $search]) }}"
                           class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ ($filter ?? '') === 'selesai' ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                            Selesai
                        </a>
                    </div>
                @endif
            </div>

           <!-- Kartu Statistik Atas (Khusus Murid) -->
            @if (Auth::user()->role === 'murid')
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                        <div class="flex items-center justify-between text-slate-500 text-xs font-semibold mb-2">
                            <span>Kelas Aktif</span>
                            <span class="p-1.5 rounded-lg bg-blue-50 text-blue-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between">
                            <span class="text-3xl font-bold text-slate-900">{{ $totalActiveClasses }}</span>
                            <span class="text-xs text-slate-400">{{ Auth::user()->prodi ?: 'Semester Aktif' }}</span>
                        </div>
                    </div>

                    <!-- Kartu Tugas Menunggu: 0 = Hijau ("Tidak ada tugas"), > 0 = Kuning ("Belum dikumpulkan") -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                        <div class="flex items-center justify-between text-slate-500 text-xs font-semibold mb-2">
                            <span>Tugas Menunggu</span>
                            @if ($pendingTasksCount === 0)
                                <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            @else
                                <span class="p-1.5 rounded-lg bg-amber-50 text-amber-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </span>
                            @endif
                        </div>
                        <div class="flex items-baseline justify-between">
                            <span class="text-3xl font-bold text-slate-900">{{ $pendingTasksCount }}</span>
                            @if ($pendingTasksCount === 0)
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold">
                                    Tidak ada tugas
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-semibold">
                                    Belum dikumpulkan
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                        <div class="flex items-center justify-between text-slate-500 text-xs font-semibold mb-2">
                            <span>Tugas Terkumpul</span>
                            <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="text-3xl font-bold text-slate-900">{{ $submittedTasksCount }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $punctuality['badge_color'] }}">
                                {{ $punctuality['rate'] }}% tepat waktu
                            </span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Grid Utama: Daftar Kelas + Panel Kanan (Khusus Murid) -->
            <div class="grid grid-cols-1 {{ Auth::user()->role === 'murid' ? 'xl:grid-cols-12' : '' }} gap-6 items-start">
                <!-- Daftar Kartu Kelas -->
                <div class="{{ Auth::user()->role === 'murid' ? 'xl:col-span-8' : '' }}">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-slate-900">Kelas Saya</h2>
                        <span class="text-xs text-slate-400">Menampilkan {{ $classrooms->count() }} kelas</span>
                    </div>

                    @if ($classrooms->isEmpty())
                        <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-12 text-center">
                            <p class="text-slate-500 text-sm">Tidak ada kelas yang sesuai kriteria pencarian.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 {{ Auth::user()->role === 'pengajar' ? 'lg:grid-cols-3' : '' }} gap-5">
                            @foreach ($classrooms as $classroom)
                                @php
                                    $bannerHexMap = [
                                        'blue'           => '#2563eb',
                                        'bg-blue-600'    => '#2563eb',
                                        'indigo'         => '#4f46e5',
                                        'bg-indigo-600'  => '#4f46e5',
                                        'emerald'        => '#059669',
                                        'bg-emerald-600' => '#059669',
                                        'amber'          => '#d97706',
                                        'bg-amber-600'   => '#d97706',
                                        'rose'           => '#e11d48',
                                        'bg-rose-600'    => '#e11d48',
                                        'purple'         => '#7c3aed',
                                        'bg-purple-600'  => '#7c3aed',
                                    ];
                                    $bannerHex = $bannerHexMap[$classroom->banner_color ?? ''] ?? '#2563eb';
                                @endphp
                                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                                    <div>
                                        <!-- Banner Warna -->
                                        <div @style(['background-color: ' . $bannerHex])
                                             class="h-14 px-5 flex items-center justify-between text-white">
                                            @if (Auth::user()->role === 'pengajar')
                                                <span class="px-3 py-0.5 rounded-full bg-white text-slate-900 font-mono text-xs font-bold tracking-wider">
                                                    {{ $classroom->class_code }}
                                                </span>
                                                <button type="button"
                                                        @click="navigator.clipboard.writeText('{{ $classroom->class_code }}'); $dispatch('notify', 'Kode kelas {{ $classroom->class_code }} berhasil disalin!')"
                                                        title="Salin Kode Kelas"
                                                        class="p-1.5 rounded-lg bg-white/15 hover:bg-white/25 transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                </button>
                                            @else
                                                <span class="text-xs font-medium text-white/90 truncate max-w-[65%]">
                                                    {{ $classroom->schedule ?: 'Kelas Aktif' }}
                                                </span>
                                                @if (($classroom->pending_tasks_count ?? 0) > 0)
                                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[11px] font-bold">
                                                        {{ $classroom->pending_tasks_count }} Tugas
                                                    </span>
                                                @elseif (($classroom->progress['total'] ?? 0) > 0 && ($classroom->progress['percentage'] ?? 0) === 100)
                                                    <span class="px-2.5 py-0.5 rounded-full bg-white-100 text-white-900 text-[11px] font-bold">
                                                        Selesai
                                                    </span>
                                                @endif
                                            @endif
                                        </div>

                                        <!-- Isi Kartu -->
                                        <div class="p-5">
                                            <h3 class="text-base font-bold text-slate-900 line-clamp-1">{{ $classroom->name }}</h3>
                                            <p class="text-xs text-slate-500 mt-1">
                                                {{ Auth::user()->role === 'murid' ? ($classroom->teacher->name ?? 'Pengajar') : ($classroom->schedule ?: 'Jadwal belum diatur') }}
                                                @if($classroom->room) • {{ $classroom->room }} @endif
                                            </p>

                                            @if (Auth::user()->role === 'murid' && isset($classroom->progress))
                                                <div class="mt-4">
                                                    <div class="flex items-center justify-between text-[11px] font-semibold mb-1">
                                                        <span class="text-slate-500">Progres Materi & Tugas</span>
                                                        <span class="text-slate-800">{{ $classroom->progress['percentage'] }}%</span>
                                                    </div>
                                                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                                        <div class="h-full rounded-full {{ $classroom->progress['percentage'] === 100 ? 'bg-emerald-500' : 'bg-blue-600' }}"
                                                             @style(['width: ' . $classroom->progress['percentage'] . '%'])></div>
                                                    </div>
                                                </div>
                                            @else
                                                <p class="text-xs text-slate-500 mt-3 line-clamp-2">
                                                    {{ $classroom->description ?: 'Tidak ada deskripsi tambahan.' }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Footer Kartu -->
                                    <div class="px-5 py-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                        <span class="text-slate-400 font-medium">
                                            {{ Auth::user()->role === 'pengajar'
                                                ? $classroom->students->count() . ' Mahasiswa • ' . $classroom->materials->count() . ' Postingan'
                                                : ($classroom->progress['completed'] ?? 0) . '/' . ($classroom->progress['total'] ?? 0) . ' Selesai' }}
                                        </span>
                                        <a href="{{ route('classrooms.show', $classroom) }}"
                                           class="font-semibold text-blue-600 hover:text-blue-800 transition">
                                            Buka Kelas →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Panel Kanan: Tenggat Mendatang & Pembaruan Terbaru (Khusus Murid) -->
                @if (Auth::user()->role === 'murid')
                    <div class="xl:col-span-4 space-y-6">
                        <!-- Tenggat Mendatang (Ascending) -->
                        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                            <h3 class="text-sm font-bold text-slate-900 mb-4">Tenggat Mendatang</h3>
                            <div class="space-y-3">
                                @forelse ($upcomingDeadlines as $task)
                                    @php
                                        $done = $task->submissions->where('user_id', Auth::id())->isNotEmpty();
                                        $isOverdue = !$done && now()->gt($task->deadline);
                                    @endphp
                                    <a href="{{ route('classrooms.show', $task->classroom_id) }}"
                                       class="block p-3.5 rounded-xl border {{ $isOverdue ? 'border-rose-200 bg-rose-50/50 hover:border-rose-300' : 'border-slate-100 bg-slate-50/70 hover:border-blue-200' }} transition">
                                        <div class="flex items-start justify-between gap-2">
                                            <p class="text-xs font-bold text-slate-900 line-clamp-1">{{ $task->title }}</p>
                                            @if ($done)
                                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-semibold shrink-0">Terkumpul</span>
                                            @elseif ($isOverdue)
                                                <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold shrink-0">Terlambat</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-semibold shrink-0">
                                                    {{ $task->deadline->format('d M') }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-[11px] {{ $isOverdue ? 'text-rose-600 font-medium' : 'text-slate-500' }} mt-1">
                                            {{ $task->classroom->name }} • {{ $task->deadline->format('d M, H:i') }} WIB
                                        </p>
                                    </a>
                                @empty
                                    <p class="text-xs text-slate-400 text-center py-4">Tidak ada tenggat tugas terdekat.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Pembaruan Terbaru -->
                        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                            <h3 class="text-sm font-bold text-slate-900 mb-4">Informasi Terbaru</h3>
                            <div class="space-y-3">
                                @forelse ($recentUpdates as $update)
                                    <a href="{{ route('classrooms.show', $update->classroom_id) }}"
                                       class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition">
                                        <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-xs font-semibold text-slate-800 line-clamp-2">{{ $update->title }}</p>
                                            <p class="text-[11px] text-slate-400 mt-0.5">
                                                {{ $update->created_at->diffForHumans() }} • {{ $update->classroom->name }}
                                            </p>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-xs text-slate-400 text-center py-4">Belum ada pembaruan aktivitas.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </main>

        <!-- POP-UP MODAL: Buat Kelas Baru (Pengajar) -->
        @if (Auth::user()->role === 'pengajar')
            <div x-show="openCreateModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
                <div @click.away="openCreateModal = false"
                     class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-slate-900">Buat Ruang Kelas Baru</h3>
                        <button type="button" @click="openCreateModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                    </div>

                    <form method="POST" action="{{ route('classrooms.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kelas / Mata Kuliah *</label>
                            <input type="text" name="name" required placeholder="Contoh: Pengembangan Aplikasi Web"
                                   class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Jadwal Pembelajaran</label>
                                <input type="text" name="schedule" placeholder="Senin, 08:00 - 10:30 WIB"
                                       class="w-full rounded-xl border-slate-200 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Ruangan / Platform</label>
                                <input type="text" name="room" placeholder="Gedung F1.4 / Hybrid"
                                       class="w-full rounded-xl border-slate-200 text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Singkat</label>
                            <textarea name="description" rows="2" placeholder="Deskripsi atau capaian pembelajaran kelas..."
                                      class="w-full rounded-xl border-slate-200 text-sm"></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Warna Tema Banner Kelas</label>
                            <div class="flex items-center gap-3">
                                @foreach (['bg-blue-600', 'bg-indigo-700', 'bg-emerald-700', 'bg-amber-700', 'bg-rose-600'] as $color)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="banner_color" value="{{ $color }}" class="peer sr-only" {{ $color === 'bg-blue-600' ? 'checked' : '' }}>
                                        <span class="block w-8 h-8 rounded-full {{ $color }} ring-2 ring-offset-2 ring-transparent peer-checked:ring-slate-900"></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-3 flex justify-end gap-2">
                            <button type="button" @click="openCreateModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Batal</button>
                            <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl">Simpan & Buat Kelas</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- POP-UP MODAL: Gabung Kelas (Murid) -->
        @if (Auth::user()->role === 'murid')
            <div x-show="openJoinModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
                <div @click.away="openJoinModal = false"
                     class="bg-white border border-slate-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-bold text-slate-900">Gabung ke Kelas</h3>
                        <button type="button" @click="openJoinModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                    </div>
                    <p class="text-xs text-slate-500 mb-4">Masukkan 6 karakter kode kelas yang dibagikan oleh pengajar Anda.</p>

                    <form method="POST" action="{{ route('classrooms.join') }}" class="space-y-4">
                        @csrf
                        <input type="text" name="class_code" maxlength="6" required placeholder="PAW101"
                               class="w-full text-center font-mono text-lg uppercase tracking-widest rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                        <div class="flex justify-end gap-2">
                            <button type="button" @click="openJoinModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Batal</button>
                            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl">Gabung Sekarang</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>