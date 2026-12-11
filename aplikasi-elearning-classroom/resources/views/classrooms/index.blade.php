<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Kelas ({{ ucfirst(auth()->user()->role) }})
        </h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
        {{-- Notifikasi Sukses & Error --}}
        @if (session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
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

        {{-- Form Buat Kelas (Pengajar) atau Gabung Kelas (Murid) --}}
        <div class="bg-white p-6 shadow sm:rounded-lg">
            @if (auth()->user()->role === 'pengajar')
                <h3 class="font-bold text-lg mb-4">Buat Kelas Baru</h3>
                <form action="{{ route('classrooms.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium">Nama Kelas</label>
                        <input type="text" name="name" required class="w-full border-gray-300 rounded mt-1" placeholder="Contoh: Pemrograman Aplikasi Web">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="2" class="w-full border-gray-300 rounded mt-1"></textarea>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        + Buat Kelas
                    </button>
                </form>
            @else
                <h3 class="font-bold text-lg mb-4">Gabung Kelas dengan Kode</h3>
                <form action="{{ route('classrooms.join') }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="text" name="class_code" maxlength="6" required class="border-gray-300 rounded uppercase" placeholder="Kode 6 Huruf">
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Gabung
                    </button>
                </form>
            @endif
        </div>

        {{-- Grid Daftar Kelas --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($classrooms as $classroom)
                <div class="bg-white p-6 shadow sm:rounded-lg flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start">
                            <h4 class="font-bold text-lg text-gray-900">{{ $classroom->name }}</h4>
                            <span class="text-xs font-mono bg-gray-100 px-2 py-1 rounded">
                                {{ $classroom->class_code }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">{{ $classroom->description ?? 'Tidak ada deskripsi.' }}</p>
                        @if (auth()->user()->role === 'murid')
                            <p class="text-xs text-gray-500 mt-3">Pengajar: {{ $classroom->teacher->name }}</p>
                        @endif
                    </div>

                    <div class="mt-6 pt-4 border-t flex justify-between items-center">
                        <a href="{{ route('classrooms.show', $classroom) }}" class="text-blue-600 font-semibold hover:underline">
                            Masuk Kelas →
                        </a>

                        @if (auth()->user()->role === 'pengajar')
                            <form action="{{ route('classrooms.destroy', $classroom) }}" method="POST" onsubmit="return confirm('Hapus kelas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-3">Belum ada kelas tersedia.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>