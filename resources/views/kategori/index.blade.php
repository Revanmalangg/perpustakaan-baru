<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow rounded">
            <h2 class="font-bold text-lg mb-4">Manajemen Kategori</h2>
            
            <form action="{{ route('kategori.store') }}" method="POST" class="mb-6 flex">
                @csrf
                <input type="text" name="NamaKategori" placeholder="Nama Kategori Baru" class="border-gray-300 rounded-l w-full" required>
                <button type="submit" class="bg-green-500 text-white px-4 rounded-r">Tambah</button>
            </form>

            <table class="w-full border">
                <tr class="bg-gray-100">
                    <th class="border p-2">Nama Kategori</th>
                    <th class="border p-2">Aksi</th>
                </tr>
                @foreach($kategori as $k)
                <tr>
                    <td class="border p-2">{{ $k->NamaKategori }}</td>
                    <td class="border p-2">
                        <form action="{{ route('kategori.destroy', $k->KategoriID) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="text-red-500">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</x-app-layout>