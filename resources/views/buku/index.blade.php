<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pendataan Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <a href="{{ route('buku.create') }}"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        + Tambah Buku
                    </a>
                </div>

                <table class="w-full mt-4 border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Judul</th>
                            <th class="border p-2">Penulis</th>
                            <th class="border p-2">Penerbit</th>
                            <th class="border p-2">Tahun Terbit</th>
                            <th class="border p-2">Kategori</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($buku as $b)
                            <tr>
                                <td class="border p-2">{{ $b->Judul }}</td>
                                <td class="border p-2">{{ $b->Penulis }}</td>
                                <td class="border p-2">{{ $b->Penerbit }}</td>
                                <td class="border p-2 text-center">{{ $b->TahunTerbit }}</td>
                                <td class="border p-2">
                                    @foreach($b->kategori as $kat)
                                        <span
                                            class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mb-1">
                                            {{ $kat->NamaKategori }}
                                        </span>
                                    @endforeach
                                </td>
                                <td class="border p-2">
                                    <div class="flex justify-center items-center space-x-2">
                                        {{-- TOMBOL UNTUK ADMIN & PETUGAS --}}
                                        @if(auth()->user()->role != 'peminjam')
                                            <a href="{{ route('buku.edit', $b->BukuID) }}"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('buku.destroy', $b->BukuID) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                        {{-- TOMBOL UNTUK PEMINJAM --}}
                                        @if(auth()->user()->role == 'peminjam')
                                            <form action="{{ route('pinjam.buku', $b->BukuID) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">
                                                    Pinjam Buku
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>