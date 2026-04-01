<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('buku.store') }}" method="POST" class="bg-white p-6 shadow rounded">
                @csrf
                <div class="mb-4">
                    <label>Judul Buku</label>
                    <input type="text" name="Judul" class="w-full border-gray-300 rounded" required>
                </div>
                <div class="mb-4">
                    <label>Penulis</label>
                    <input type="text" name="Penulis" class="w-full border-gray-300 rounded" required>
                </div>
                <div class="mb-4">
                    <label>Penerbit</label>
                    <input type="text" name="Penerbit" class="w-full border-gray-300 rounded" required>
                </div>
                <div class="mb-4">
                    <label>Tahun Terbit</label>
                    <input type="number" name="TahunTerbit" class="w-full border-gray-300 rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block font-bold mb-2">Pilih Kategori</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach($kategori as $k)
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="KategoriID[]" value="{{ $k->KategoriID }}"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                <span class="ml-2 text-sm text-gray-600">{{ $k->NamaKategori }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Simpan Buku</button>
            </form>
        </div>
    </div>
</x-app-layout>