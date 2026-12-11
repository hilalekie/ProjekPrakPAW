<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $classroom->name }}
                </h2>
                <p class="text-sm text-gray-500">
                    Pengajar: {{ $classroom->teacher->name }} | Kode Kelas: <strong class="font-mono">{{ $classroom->class_code }}</strong>
                </p>
            </div>
            <a href="{{ route('classrooms.index') }}" class="text-sm text-gray-600 hover:underline">← Kembali</a>
        </div>
    </x-slot>

    @php
        $isTeacher = $classroom->user_id === auth()->id();
    @endphp

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="p-4 bg-red-100 text-red-800 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Pengaturan Kelas (Update Kelas untuk Pengajar / Keluar Kelas untuk Murid) --}}
        <div class="bg-white p-6 shadow sm:rounded-lg">
            @if ($isTeacher)
                <h3 class="font-bold text-md mb-3">Edit Informasi Kelas</h3>
                <form action="{{ route('classrooms.update', $classroom) }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" value="{{ $classroom->name }}" required class="border-gray-300 rounded">
                    <input type="text" name="description" value="{{ $classroom->description }}" placeholder="Deskripsi" class="border-gray-300 rounded">
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700">Simpan Perubahan</button>
                </form>
            @else
                <div class="flex justify-between items-center">
                    <p class="text-gray-700">{{ $classroom->description ?? 'Selamat datang di kelas.' }}</p>
                    <form action="{{ route('classrooms.students.remove', [$classroom, auth()->id()]) }}" method="POST" onsubmit="return confirm('Keluar dari kelas ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-600 text-white text-sm rounded">Keluar Kelas</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- KOLOM KIRI (2/3): MATERI & TUGAS --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Form Tambah Materi/Tugas (Khusus Pengajar) --}}
                @if ($isTeacher)
                    <div class="bg-white p-6 shadow sm:rounded-lg">
                        <h3 class="font-bold text-lg mb-4">Tambah Materi / Tugas</h3>
                        <form action="{{ route('classrooms.materials.store', $classroom) }}" method="POST" class="space-y-3">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <input type="text" name="title" required placeholder="Judul Materi / Tugas" class="border-gray-300 rounded">
                                <select name="type" class="border-gray-300 rounded">
                                    <option value="materi">Materi</option>
                                    <option value="tugas">Tugas</option>
                                </select>
                            </div>
                            <textarea name="content" rows="3" required placeholder="Isi materi atau instruksi tugas..." class="w-full border-gray-300 rounded"></textarea>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <input type="url" name="link_url" placeholder="Link Pendukung (Opsional, https://...)" class="border-gray-300 rounded">
                                <input type="datetime-local" name="deadline" class="border-gray-300 rounded" title="Deadline (Opsional untuk Tugas)">
                            </div>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-black rounded hover:bg-blue-700">Posting</button>
                        </form>
                    </div>
                @endif

                {{-- Daftar Materi & Tugas --}}
                @forelse ($classroom->materials as $material)
                    <div class="bg-white p-6 shadow sm:rounded-lg space-y-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="text-xs uppercase font-bold px-2 py-1 rounded {{ $material->type === 'tugas' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $material->type }}
                                </span>
                                <h4 class="font-bold text-lg mt-2">{{ $material->title }}</h4>
                                @if ($material->deadline)
                                    <p class="text-xs text-red-600">Tenggat: {{ \Carbon\Carbon::parse($material->deadline)->format('d M Y H:i') }}</p>
                                @endif
                            </div>

                            @if ($isTeacher)
                                <form action="{{ route('materials.destroy', $material) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:underline">Hapus</button>
                                </form>
                            @endif
                        </div>

                        <p class="text-gray-700 whitespace-pre-line">{{ $material->content }}</p>

                        @if ($material->link_url)
                            <a href="{{ $material->link_url }}" target="_blank" class="inline-block text-sm text-blue-600 underline">
                                Buka Lampiran / Link Materi ↗
                            </a>
                        @endif

                        {{-- Form Edit Materi/Tugas (Khusus Pengajar) --}}
                        @if ($isTeacher)
                            <details class="border-t pt-3 text-sm">
                                <summary class="cursor-pointer text-gray-600 font-medium">Edit {{ ucfirst($material->type) }}</summary>
                                <form action="{{ route('materials.update', $material) }}" method="POST" class="mt-3 space-y-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="title" value="{{ $material->title }}" required class="w-full border-gray-300 rounded text-sm">
                                    <select name="type" class="w-full border-gray-300 rounded text-sm">
                                        <option value="materi" @selected($material->type === 'materi')>Materi</option>
                                        <option value="tugas" @selected($material->type === 'tugas')>Tugas</option>
                                    </select>
                                    <textarea name="content" rows="2" required class="w-full border-gray-300 rounded text-sm">{{ $material->content }}</textarea>
                                    <input type="url" name="link_url" value="{{ $material->link_url }}" placeholder="Link URL" class="w-full border-gray-300 rounded text-sm">
                                    <button type="submit" class="px-3 py-1 bg-gray-800 text-white rounded text-xs">Update</button>
                                </form>
                            </details>
                        @endif

                        {{-- Bagian Pengumpulan Tugas (Jika tipe == tugas) --}}
                        @if ($material->type === 'tugas')
                            <div class="border-t pt-4 bg-gray-50 p-4 rounded">
                                @if ($isTeacher)
                                    <h5 class="font-semibold text-sm mb-2">Pengumpulan Siswa ({{ $material->submissions->count() }}/{{ $classroom->students->count() }})</h5>
                                    <ul class="space-y-2 text-sm">
                                        @forelse ($material->submissions as $sub)
                                            <li class="flex justify-between items-center bg-white p-2 rounded border">
                                                <div>
                                                    <strong>{{ $sub->student->name }}</strong>
                                                    @if ($sub->notes)
                                                        <span class="text-gray-500">- {{ $sub->notes }}</span>
                                                    @endif
                                                </div>
                                                <a href="{{ $sub->answer_link }}" target="_blank" class="text-blue-600 underline">Lihat Jawaban ↗</a>
                                            </li>
                                        @empty
                                            <li class="text-gray-500">Belum ada siswa yang mengumpulkan.</li>
                                        @endforelse
                                    </ul>
                                @else
                                    @php
                                        $mySubmission = $material->submissions->where('user_id', auth()->id())->first();
                                    @endphp
                                    <h5 class="font-semibold text-sm mb-2">Jawaban Anda</h5>
                                    <form action="{{ route('submissions.store', $material) }}" method="POST" class="space-y-2">
                                        @csrf
                                        <input type="url" name="answer_link" value="{{ $mySubmission->answer_link ?? '' }}" required placeholder="Link Tugas (Google Drive / GitHub)" class="w-full border-gray-300 rounded text-sm">
                                        <input type="text" name="notes" value="{{ $mySubmission->notes ?? '' }}" placeholder="Catatan tambahan (opsional)" class="w-full border-gray-300 rounded text-sm">
                                        <button type="submit" class="px-3 py-1.5 bg-green-600 text-black text-sm rounded">
                                            {{ $mySubmission ? 'Perbarui Jawaban' : 'Kumpulkan Tugas' }}
                                        </button>
                                    </form>

                                    @if ($mySubmission)
                                        <form action="{{ route('submissions.destroy', $mySubmission) }}" method="POST" class="mt-2">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-red-600 hover:underline">Batalkan Pengumpulan</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-white p-6 shadow sm:rounded-lg text-gray-500">
                        Belum ada materi atau tugas di kelas ini.
                    </div>
                @endforelse
            </div>

            {{-- KOLOM KANAN (1/3): DAFTAR SISWA --}}
            <div class="bg-white p-6 shadow sm:rounded-lg h-fit">
                <h3 class="font-bold text-lg mb-4">Daftar Siswa ({{ $classroom->students->count() }})</h3>
                <ul class="divide-y">
                    @forelse ($classroom->students as $student)
                        <li class="py-3 flex justify-between items-center">
                            <div>
                                <p class="font-medium text-sm text-gray-900">{{ $student->name }}</p>
                                <p class="text-xs text-gray-500">{{ $student->email }}</p>
                            </div>
                            @if ($isTeacher)
                                <form action="{{ route('classrooms.students.remove', [$classroom, $student]) }}" method="POST" onsubmit="return confirm('Keluarkan siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:underline">Keluarkan</button>
                                </form>
                            @endif
                        </li>
                    @empty
                        <li class="text-sm text-gray-500">Belum ada siswa yang bergabung.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>