<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan & Konfirmasi Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Peminjam</th>
                            <th class="border p-2">Buku</th>
                            <th class="border p-2">Tgl Pinjam</th>
                            <th class="border p-2">Tgl Kembali</th>
                            <th class="border p-2">Status</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjaman as $p)
                            <tr>
                                <td class="border p-2">{{ $p->user->Username }}</td>
                                <td class="border p-2">{{ $p->buku->Judul }}</td>
                                <td class="border p-2 text-center">{{ $p->TanggalPeminjaman }}</td>
                                <td class="border p-2 text-center">{{ $p->TanggalPengembalian }}</td>
                                <td class="border p-2 text-center">
                                    <span class="px-2 py-1 rounded text-xs {{ $p->StatusPeminjaman == 'Dipinjam' ? 'bg-yellow-200 text-yellow-800' : 'bg-green-200 text-green-800' }}">
                                        {{ $p->StatusPeminjaman }}
                                    </span>
                                </td>
                                <td class="border p-2 text-center">
                                    @if($p->StatusPeminjaman == 'Dipinjam')
                                        <form action="{{ route('peminjaman.konfirmasi', $p->PeminjamanID) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs">
                                                Konfirmasi Kembali
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-xs italic">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>