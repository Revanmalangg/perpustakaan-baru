<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Koleksi Pinjaman Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Judul Buku</th>
                            <th class="border p-2">Tanggal Pinjam</th>
                            <th class="border p-2">Tenggat Pengembalian</th>
                            <th class="border p-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($koleksi as $k)
                            <tr>
                                <td class="border p-2">{{ $k->buku->Judul }}</td>
                                <td class="border p-2 text-center">{{ $k->TanggalPeminjaman }}</td>
                                <td class="border p-2 text-center text-red-600 font-bold">{{ $k->TanggalPengembalian }}</td>
                                <td class="border p-2 text-center">
                                    <span class="px-2 py-1 rounded bg-yellow-200 text-yellow-800 text-xs">
                                        {{ $k->StatusPeminjaman }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center p-4">Kamu belum meminjam buku apapun.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>