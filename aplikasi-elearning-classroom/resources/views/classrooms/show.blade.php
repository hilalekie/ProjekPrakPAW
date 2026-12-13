<x-app-layout :title="$classroom->name">
    @php
        $bannerColor = $classroom->banner_color ?? 'bg-blue-600';
        $punctuality = !$isTeacher ? Auth::user()->punctuality_stats : null;
    @endphp

    <div x-data="{
            openPostModal: false,
            openEditClassModal: false,
            openCoTeacherModal: false,
            activeSubmitModal: null,
            submitTab: 'link',
            postType: 'materi',
            confirmModal: {
                open: false,
                title: '',
                message: '',
                action: '',
                buttonText: 'Ya, Lanjutkan'
            },
            askConfirm(title, message, action, buttonText = 'Ya, Lanjutkan') {
                this.confirmModal = { open: true, title, message, action, buttonText };
            }
         }"
         class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <!-- Tombol Kembali di Sudut Kiri Atas Halaman -->
        <div class="mb-5">
            <a href="{{ route('classrooms.index') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-sm transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Daftar Kelas</span>
            </a>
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

        <!-- Hero Banner Kelas -->
        @php
            $bannerHexMap = [
                'blue'           => '#2563eb',
                'bg-blue-600'    => '#2563eb',
                'indigo'         => '#4338ca',
                'bg-indigo-600'  => '#4338ca',
                'bg-indigo-700'  => '#4338ca',
                'emerald'        => '#047857',
                'bg-emerald-600' => '#047857',
                'bg-emerald-700' => '#047857',
                'amber'          => '#b45309',
                'bg-amber-600'   => '#b45309',
                'bg-amber-700'   => '#b45309',
                'rose'           => '#e11d48',
                'bg-rose-600'    => '#e11d48',
                'purple'         => '#7c3aed',
                'bg-purple-600'  => '#7c3aed',
            ];
            $bannerHex = $bannerHexMap[$classroom->banner_color ?? ''] ?? '#2563eb';
        @endphp
        <div @style(['background-color: '.$bannerHex])
             class="rounded-2xl p-6 sm:p-8 text-white shadow-sm mb-6">
            <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $classroom->name }}</h1>
                    <p class="text-sm text-white/90 mt-1.5">
                        Pengajar: {{ $classroom->teacher->name }}
                        @if ($classroom->coTeachers->isNotEmpty())
                            & {{ $classroom->coTeachers->pluck('name')->join(', ') }}
                        @endif
                    </p>
                    <div class="flex items-center gap-4 flex-wrap mt-3 text-xs text-white/85">
                        @if($classroom->schedule)
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $classroom->schedule }}
                            </span>
                        @endif
                        @if($classroom->room)
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $classroom->room }}
                            </span>
                        @endif
                        @if($classroom->description)
                            <span>• {{ $classroom->description }}</span>
                        @endif
                    </div>
                </div>

                <!-- Aksi Kelas & Kode Kelas -->
                <div class="flex flex-col sm:flex-row md:flex-col items-start sm:items-center md:items-end gap-3">
                    <div class="flex items-center gap-2">
                        @if ($isTeacher)
                            <button type="button" @click="openEditClassModal = true"
                                    class="px-3 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 border border-white/25 text-xs font-semibold text-white transition">
                                Edit Info Kelas
                            </button>
                            @if ($classroom->user_id === Auth::id())
                                <button type="button"
                                        @click="askConfirm('Hapus Kelas Permanen?', 'Seluruh materi, tugas, dan data pengumpulan di kelas {{ addslashes($classroom->name) }} akan dihapus permanen.', '{{ route('classrooms.destroy', $classroom) }}', 'Ya, Hapus Kelas')"
                                        class="px-3 py-1.5 rounded-lg bg-red-500/85 hover:bg-red-600 text-xs font-semibold text-white transition">
                                    Hapus Kelas
                                </button>
                            @endif
                        @else
                            <button type="button"
                                    @click="askConfirm('Keluar dari Kelas?', 'Anda akan keluar dari kelas {{ addslashes($classroom->name) }}. Untuk bergabung kembali, Anda memerlukan kode kelas dari pengajar.', '{{ route('classrooms.students.remove', [$classroom, Auth::id()]) }}', 'Ya, Keluar Kelas')"
                                    class="px-3.5 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 border border-white/25 text-xs font-semibold text-white transition">
                                Keluar Kelas
                            </button>
                        @endif
                    </div>

                    @if ($isTeacher)
                        <div class="bg-white text-slate-900 px-4 py-2 rounded-xl flex items-center gap-3 shadow-sm">
                            <div>
                                <p class="text-[10px] font-semibold uppercase text-slate-400">Kode Kelas</p>
                                <p class="font-mono text-sm font-bold tracking-wider">{{ $classroom->class_code }}</p>
                            </div>
                            <button type="button"
                                    @click="navigator.clipboard.writeText('{{ $classroom->class_code }}'); $dispatch('notify', 'Kode kelas {{ $classroom->class_code }} berhasil disalin!')"
                                    title="Salin Kode Kelas" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bar Progres Belajar Kelas (Khusus Murid) -->
        @if (!$isTeacher && $studentProgress)
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm mb-8">
                <div class="flex items-center justify-between text-xs font-bold mb-2">
                    <span class="text-slate-700">Progres Penyelesaian Materi & Tugas Kelas Ini</span>
                    <span class="text-blue-600">{{ $studentProgress['percentage'] }}% ({{ $studentProgress['completed'] }}/{{ $studentProgress['total'] }} Selesai)</span>
                </div>
                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full {{ $studentProgress['percentage'] === 100 ? 'bg-emerald-500' : 'bg-blue-600' }} transition-all duration-300"
                         x-bind:style="{ width: '{{ $studentProgress['percentage'] }}%' }"></div>
                </div>
            </div>
        @endif

        <!-- Layout 2 Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Kolom Kiri (8 Kolom): Stream Materi, Pengumuman & Tugas -->
            <div class="lg:col-span-8 space-y-6">
                @if ($isTeacher)
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center uppercase shrink-0">
                                {{ substr(Auth::user()->name, 0, 2) }}
                            </div>
                            <span class="text-xs sm:text-sm text-slate-500">Bagikan materi pembelajaran, tugas, atau pengumuman kelas...</span>
                        </div>
                        <button type="button" @click="openPostModal = true"
                                class="w-full sm:w-auto px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-sm shrink-0 transition">
                            + Buat Postingan
                        </button>
                    </div>
                @endif

                <!-- Feed Postingan -->
                @forelse ($classroom->materials as $material)
                    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                @if ($material->type === 'tugas')
                                    <span class="px-2.5 py-0.5 rounded-md bg-amber-100 text-amber-800 text-xs font-bold uppercase">TUGAS</span>
                                    @if ($material->deadline)
                                        <span class="px-2.5 py-0.5 rounded-md bg-red-50 text-red-600 text-xs font-medium">
                                            Tenggat: {{ $material->deadline->format('d M Y, H:i') }} WIB
                                        </span>
                                    @endif
                                @elseif ($material->type === 'pengumuman')
                                    <span class="px-2.5 py-0.5 rounded-md bg-purple-100 text-purple-700 text-xs font-bold uppercase">PENGUMUMAN</span>
                                    <span class="text-xs text-slate-400">Diposting {{ $material->created_at->format('d M Y') }}</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-md bg-blue-100 text-blue-700 text-xs font-bold uppercase">MATERI</span>
                                    <span class="text-xs text-slate-400">Diposting {{ $material->created_at->format('d M Y') }}</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-3">
                                @if (!$isTeacher && $material->type !== 'tugas')
                                    @php $isDone = in_array($material->id, $completedMaterialIds); @endphp
                                    <form method="POST" action="{{ route('materials.complete', $material) }}">
                                        @csrf
                                        <button type="submit"
                                                class="px-3 py-1 rounded-lg text-xs font-semibold border transition {{ $isDone ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                                            {{ $isDone ? 'Selesai Dibaca' : 'Tandai Selesai' }}
                                        </button>
                                    </form>
                                @endif

                                @if ($isTeacher)
                                    <button type="button"
                                            @click="askConfirm('Hapus Postingan?', 'Postingan {{ addslashes($material->title) }} akan dihapus permanen beserta seluruh data terkait.', '{{ route('materials.destroy', $material) }}', 'Ya, Hapus')"
                                            class="text-xs text-red-500 hover:text-red-700 font-medium">
                                        Hapus
                                    </button>
                                @endif
                            </div>
                        </div>

                        <h3 class="text-lg font-bold text-slate-900">{{ $material->title }}</h3>
                        <p class="text-sm text-slate-600 mt-2 whitespace-pre-line">{{ $material->content }}</p>

                        @if ($material->link_url)
                            <div class="mt-4">
                                <a href="{{ $material->link_url }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-blue-600 hover:bg-blue-50 transition">
                                    Buka Lampiran ↗
                                </a>
                            </div>
                        @endif

                        <!-- Area Khusus Tugas + Komentar Privat per Submission -->
                        @if ($material->type === 'tugas')
                            <div class="mt-6 pt-5 border-t border-slate-100 bg-slate-50/70 -mx-6 -mb-6 p-6 rounded-b-2xl">
                                @if ($isTeacher)
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">
                                        Pengumpulan & Penilaian Mahasiswa ({{ $material->submissions->count() }}/{{ $classroom->students->count() }})
                                    </h4>
                                    @forelse ($material->submissions as $sub)
                                        <div class="bg-white border border-slate-200 rounded-xl p-4 mb-3 space-y-3">
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                                <div>
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <p class="text-sm font-bold text-slate-900">{{ $sub->student->name }}</p>
                                                        @if ($sub->is_on_time)
                                                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold">Tepat Waktu</span>
                                                        @else
                                                            <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold">Terlambat</span>
                                                        @endif
                                                        @if (!is_null($sub->grade))
                                                            <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-bold">Nilai: {{ $sub->grade }}/100</span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="flex items-center gap-2">
                                                    @if ($sub->answer_link)
                                                        <a href="{{ $sub->answer_link }}" target="_blank"
                                                           class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                                                            Buka Tautan ↗
                                                        </a>
                                                    @endif
                                                    @if ($sub->file_path)
                                                        <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank"
                                                           class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-semibold hover:bg-emerald-100">
                                                            Unduh File ({{ $sub->original_filename ?? 'Lampiran' }})
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Form Penilaian Pengajar -->
                                            <form method="POST" action="{{ route('submissions.grade', $sub) }}"
                                                  class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                                @csrf @method('PATCH')
                                                <input type="number" name="grade" min="0" max="100" required value="{{ $sub->grade }}"
                                                       placeholder="Nilai (0-100)"
                                                       class="w-full sm:w-28 rounded-lg border-slate-200 text-xs">
                                                <input type="text" name="feedback" placeholder="Catatan evaluasi penilaian (opsional)..."
                                                       class="flex-1 rounded-lg border-slate-200 text-xs">
                                                <button type="submit" class="px-3.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg">
                                                    Simpan Nilai
                                                </button>
                                            </form>

                                            <!-- Percakapan Privat Pengajar & Murid Pemilik Submission -->
                                            <div class="pt-3 border-t border-slate-100 space-y-2">
                                                <p class="text-[11px] font-semibold text-slate-400">Catatan Privat Pengumpulan ({{ $sub->comments->count() }})</p>
                                                @foreach ($sub->comments as $comment)
                                                    <div class="p-2.5 rounded-lg {{ $comment->user->role === 'pengajar' ? 'bg-blue-50/70 text-slate-800' : 'bg-slate-50 text-slate-700' }} text-xs">
                                                        <div class="flex justify-between text-[11px] mb-0.5">
                                                            <span class="font-bold">{{ $comment->user->name }}</span>
                                                            <span class="text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                                                        </div>
                                                        <p>{{ $comment->body }}</p>
                                                    </div>
                                                @endforeach

                                                <form method="POST" action="{{ route('submissions.comments.store', $sub) }}" class="flex items-center gap-2 pt-1">
                                                    @csrf
                                                    <input type="text" name="body" required placeholder="Balas catatan kepada {{ $sub->student->name }}..."
                                                           class="flex-1 rounded-lg border-slate-200 text-xs">
                                                    <button type="submit" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg">
                                                        Kirim
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-xs text-slate-400">Belum ada mahasiswa yang mengumpulkan tugas ini.</p>
                                    @endforelse
                                @else
                                    @php $mySub = $material->submissions->where('user_id', Auth::id())->first(); @endphp
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <h4 class="text-sm font-bold text-slate-900">Status Pengumpulan Anda</h4>
                                                @if ($mySub)
                                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">Terkumpul</span>
                                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $mySub->is_on_time ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700' }}">
                                                        {{ $mySub->is_on_time ? 'Tepat Waktu' : 'Melewati Tenggat' }}
                                                    </span>
                                                    @if (!is_null($mySub->grade))
                                                        <span class="px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-xs font-bold">
                                                            Nilai: {{ $mySub->grade }}/100
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">Belum Dikumpulkan</span>
                                                @endif
                                            </div>

                                            @if ($mySub)
                                                <div class="mt-2 flex items-center gap-3 text-xs">
                                                    @if ($mySub->answer_link)
                                                        <a href="{{ $mySub->answer_link }}" target="_blank" class="text-blue-600 font-semibold hover:underline">Lihat Tautan Terkirim ↗</a>
                                                    @endif
                                                    @if ($mySub->file_path)
                                                        <a href="{{ asset('storage/' . $mySub->file_path) }}" target="_blank" class="text-emerald-600 font-semibold hover:underline">
                                                            File: {{ $mySub->original_filename }}
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>

                                        <div class="flex items-center gap-3">
                                            @if ($mySub)
                                                <button type="button"
                                                        @click="askConfirm('Batalkan Pengumpulan Tugas?', 'Jawaban Anda pada tugas {{ addslashes($material->title) }} akan dihapus dan status kembali menjadi belum dikumpulkan.', '{{ route('submissions.destroy', $mySub) }}', 'Ya, Batalkan')"
                                                        class="text-xs font-semibold text-red-600 hover:underline">
                                                    Batalkan
                                                </button>
                                            @endif
                                            <button type="button" @click="activeSubmitModal = {{ $material->id }}; submitTab = '{{ $mySub?->file_path ? 'file' : 'link' }}'"
                                                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                                                {{ $mySub ? 'Perbarui Jawaban' : 'Kumpulkan Tugas' }}
                                            </button>
                                        </div>
                                    </div>

                                    @if ($mySub)
                                        <div class="mt-4 pt-4 border-t border-slate-200/80 space-y-2.5">
                                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Komentar Privat Tugas (Hanya Anda & Pengajar)</p>
                                            @forelse ($mySub->comments as $comment)
                                                <div class="p-3 rounded-xl {{ $comment->user->role === 'pengajar' ? 'bg-blue-50 border border-blue-100' : 'bg-white border border-slate-200' }} text-xs">
                                                    <div class="flex justify-between mb-1">
                                                        <span class="font-bold text-slate-900">
                                                            {{ $comment->user->name }}
                                                            @if($comment->user->role === 'pengajar')
                                                                <span class="ml-1 px-1.5 py-0.5 rounded bg-blue-100 text-blue-700 text-[10px]">Pengajar</span>
                                                            @endif
                                                        </span>
                                                        <span class="text-[10px] text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <p class="text-slate-700">{{ $comment->body }}</p>
                                                </div>
                                            @empty
                                                <p class="text-xs text-slate-400">Belum ada catatan timbal balik pada tugas ini.</p>
                                            @endforelse

                                            <form method="POST" action="{{ route('submissions.comments.store', $mySub) }}" class="flex items-center gap-2 pt-1">
                                                @csrf
                                                <input type="text" name="body" required placeholder="Tulis pesan atau pertanyaan untuk pengajar..."
                                                       class="flex-1 rounded-xl border-slate-200 text-xs bg-white">
                                                <button type="submit" class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl">
                                                    Kirim
                                                </button>
                                            </form>
                                        </div>
                                    @endif

                                    <!-- POP-UP MODAL: Pengumpulan Tugas Murid -->
                                    <div x-show="activeSubmitModal === {{ $material->id }}" x-cloak
                                         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
                                        <div @click.away="activeSubmitModal = null"
                                             class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full p-6 shadow-xl">
                                            <div class="flex items-center justify-between mb-3">
                                                <h3 class="text-base font-bold text-slate-900">Kumpulkan Tugas: {{ $material->title }}</h3>
                                                <button type="button" @click="activeSubmitModal = null" class="text-slate-400 hover:text-slate-600">✕</button>
                                            </div>

                                            <div class="grid grid-cols-2 bg-slate-100 p-1 rounded-xl mb-4 text-xs font-semibold">
                                                <button type="button" @click="submitTab = 'link'"
                                                        :class="submitTab === 'link' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'"
                                                        class="py-2 rounded-lg transition">Tautan URL / Drive</button>
                                                <button type="button" @click="submitTab = 'file'"
                                                        :class="submitTab === 'file' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'"
                                                        class="py-2 rounded-lg transition">Upload File / Folder (.ZIP)</button>
                                            </div>

                                            <form method="POST" action="{{ route('submissions.store', $material) }}" enctype="multipart/form-data" class="space-y-4">
                                                @csrf
                                                <div x-show="submitTab === 'link'">
                                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tautan Jawaban (GitHub / Google Drive / URL)</label>
                                                    <input type="url" name="answer_link" value="{{ $mySub->answer_link ?? '' }}"
                                                           placeholder="https://github.com/username/project"
                                                           class="w-full rounded-xl border-slate-200 text-sm">
                                                </div>

                                                <div x-show="submitTab === 'file'">
                                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih File atau Arsip Folder (.ZIP / .RAR / .PDF / .DOCX, Maks 15MB)</label>
                                                    <input type="file" name="submission_file"
                                                           class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                                                </div>

                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Awal untuk Pengajar (Opsional)</label>
                                                    <textarea name="notes" rows="2" placeholder="Tuliskan catatan pengumpulan..."
                                                              class="w-full rounded-xl border-slate-200 text-sm">{{ $mySub->notes ?? '' }}</textarea>
                                                </div>

                                                <div class="flex justify-end gap-2 pt-2">
                                                    <button type="button" @click="activeSubmitModal = null" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Batal</button>
                                                    <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl">Kirim Jawaban</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center text-sm text-slate-500">
                        Belum ada materi, tugas, atau pengumuman di kelas ini.
                    </div>
                @endforelse
            </div>

            <!-- Kolom Kanan (4 Kolom): Tim Pengajar & Daftar Mahasiswa -->
            <div class="lg:col-span-4 space-y-6 sticky top-24">
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-sm font-bold text-slate-900">Tim Pengajar</h2>
                        @if ($isTeacher)
                            <button type="button" @click="openCoTeacherModal = true"
                                    class="text-xs font-semibold text-blue-600 hover:underline">
                                + Tambah Pengajar
                            </button>
                        @endif
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center uppercase shrink-0">
                                {{ substr($classroom->teacher->name, 0, 2) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ $classroom->teacher->name }}</p>
                                <p class="text-[11px] text-slate-400 truncate">
                                    Pengajar Utama {{ $classroom->teacher->identity_number ? '• ' . $classroom->teacher->identity_number : '' }}
                                </p>
                            </div>
                        </div>

                        @foreach ($classroom->coTeachers as $coTeacher)
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center uppercase shrink-0">
                                        {{ substr($coTeacher->name, 0, 2) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 truncate">{{ $coTeacher->name }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">Rekan Pengajar</p>
                                    </div>
                                </div>
                                @if ($isTeacher)
                                    <button type="button"
                                            @click="askConfirm('Hapus Rekan Pengajar?', 'Hapus {{ addslashes($coTeacher->name) }} dari tim pengajar kelas ini?', '{{ route('classrooms.students.remove', [$classroom, $coTeacher]) }}', 'Ya, Hapus')"
                                            class="text-[11px] text-red-500 hover:underline">
                                        Hapus
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-sm font-bold text-slate-900">Daftar Mahasiswa</h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-600 text-xs font-semibold">
                            {{ $classroom->students->count() }} Siswa
                        </span>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse ($classroom->students as $student)
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if ($student->avatar)
                                        <img src="{{ asset('storage/' . $student->avatar) }}" class="w-8 h-8 rounded-full object-cover shrink-0">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center uppercase shrink-0">
                                            {{ substr($student->name, 0, 2) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 truncate">{{ $student->name }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">
                                            {{ $student->identity_number ?: ($student->prodi ?: 'Mahasiswa KelasKita') }}
                                        </p>
                                    </div>
                                </div>

                                @if ($isTeacher)
                                    <button type="button"
                                            @click="askConfirm('Keluarkan Mahasiswa?', 'Keluarkan {{ addslashes($student->name) }} dari kelas ini?', '{{ route('classrooms.students.remove', [$classroom, $student]) }}', 'Ya, Keluarkan')"
                                            class="text-xs text-red-500 hover:text-red-700 font-medium">
                                        Keluarkan
                                    </button>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 py-4 text-center">Belum ada mahasiswa yang bergabung.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- POP-UP MODAL KONFIRMASI UNIVERSAL (Pengganti Seluruh confirm() Browser) -->
        <div x-show="confirmModal.open" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
            <div @click.away="confirmModal.open = false"
                 class="bg-white border border-slate-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900" x-text="confirmModal.title"></h3>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed mb-5" x-text="confirmModal.message"></p>

                <div class="flex justify-end gap-2">
                    <button type="button" @click="confirmModal.open = false"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <form method="POST" :action="confirmModal.action">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl transition"
                                x-text="confirmModal.buttonText">
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- POP-UP MODAL: Buat Postingan Materi / Tugas / Pengumuman (Pengajar) -->
        @if ($isTeacher)
            <div x-show="openPostModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
                <div @click.away="openPostModal = false"
                     class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-slate-900">Buat Postingan Kelas Baru</h3>
                        <button type="button" @click="openPostModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                    </div>

                    <form method="POST" action="{{ route('classrooms.materials.store', $classroom) }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Postingan *</label>
                                <input type="text" name="title" required placeholder="Judul materi / tugas / info..."
                                       class="w-full rounded-xl border-slate-200 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Postingan</label>
                                <select name="type" x-model="postType" class="w-full rounded-xl border-slate-200 text-sm">
                                    <option value="materi">Materi</option>
                                    <option value="tugas">Tugas</option>
                                    <option value="pengumuman">Pengumuman</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Isi / Deskripsi *</label>
                            <textarea name="content" rows="3" required placeholder="Tuliskan detail materi, instruksi tugas, atau pengumuman..."
                                      class="w-full rounded-xl border-slate-200 text-sm"></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tautan Lampiran (Opsional)</label>
                                <input type="url" name="link_url" placeholder="https://..."
                                       class="w-full rounded-xl border-slate-200 text-sm">
                            </div>
                            <div x-show="postType === 'tugas'">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tenggat Waktu (Deadline)</label>
                                <input type="datetime-local" name="deadline"
                                       class="w-full rounded-xl border-slate-200 text-sm">
                            </div>
                        </div>

                        <div class="pt-3 flex justify-end gap-2">
                            <button type="button" @click="openPostModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Batal</button>
                            <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl">Publikasikan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- POP-UP MODAL: Edit Info Kelas -->
            <div x-show="openEditClassModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
                <div @click.away="openEditClassModal = false"
                     class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-slate-900">Edit Informasi Kelas</h3>
                        <button type="button" @click="openEditClassModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                    </div>

                    <form method="POST" action="{{ route('classrooms.update', $classroom) }}" class="space-y-4">
                        @csrf @method('PUT')
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kelas</label>
                            <input type="text" name="name" value="{{ $classroom->name }}" required class="w-full rounded-xl border-slate-200 text-sm">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Jadwal</label>
                                <input type="text" name="schedule" value="{{ $classroom->schedule }}" class="w-full rounded-xl border-slate-200 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Ruangan</label>
                                <input type="text" name="room" value="{{ $classroom->room }}" class="w-full rounded-xl border-slate-200 text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Warna Banner</label>
                            @php
                                $colorOptions = [
                                    'bg-blue-600'    => '#2563eb',
                                    'bg-indigo-700'  => '#4338ca',
                                    'bg-emerald-700' => '#047857',
                                    'bg-amber-700'   => '#b45309',
                                    'bg-rose-600'    => '#e11d48',
                                ];
                            @endphp
                            <div class="flex items-center gap-3">
                                @foreach ($colorOptions as $colorClass => $hex)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="banner_color" value="{{ $colorClass }}" class="peer sr-only" {{ ($classroom->banner_color ?? 'bg-blue-600') === $colorClass ? 'checked' : '' }}>
                                        <span class="block w-7 h-7 rounded-full {{ $colorClass }} ring-2 ring-offset-2 ring-transparent peer-checked:ring-slate-900"></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="pt-3 flex justify-end gap-2">
                            <button type="button" @click="openEditClassModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Batal</button>
                            <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-xs font-semibold rounded-xl">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- POP-UP MODAL: Tambah Rekan Pengajar -->
            <div x-show="openCoTeacherModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
                <div @click.away="openCoTeacherModal = false"
                     class="bg-white border border-slate-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-base font-bold text-slate-900">Undang Rekan Pengajar</h3>
                        <button type="button" @click="openCoTeacherModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                    </div>
                    <p class="text-xs text-slate-500 mb-4">Masukkan email akun pengajar lain untuk berkolaborasi mengelola kelas ini.</p>

                    <form method="POST" action="{{ route('classrooms.co-teachers.store', $classroom) }}" class="space-y-4">
                        @csrf
                        <input type="email" name="teacher_email" required placeholder="pengajar2@test.com"
                               class="w-full rounded-xl border-slate-200 text-sm">
                        <div class="flex justify-end gap-2">
                            <button type="button" @click="openCoTeacherModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Batal</button>
                            <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-xs font-semibold rounded-xl">Tambahkan Pengajar</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>