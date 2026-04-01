<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow rounded">
                <h2 class="mb-4 text-xl font-bold">Edit Buku</h2>
                <form action="{{ route('buku.update', $buku->BukuID) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label>Judul Buku</label>
                        <input type="text" name="Judul" value="{{ $buku->Judul }}" class="w-full border-gray-300 rounded" required>
                    </div>
                    <div class="mb-4">
                        <label>Penulis</label>
                        <input type="text" name="Penulis" value="{{ $buku->Penulis }}" class="w-full border-gray-300 rounded" required>
                    </div>
                    <div class="mb-4">
                        <label>Penerbit</label>
                        <input type="text" name="Penerbit" value="{{ $buku->Penerbit }}" class="w-full border-gray-300 rounded" required>
                    </div>
                    <div class="mb-4">
                        <label>Tahun Terbit</label>
                        <input type="number" name="TahunTerbit" value="{{ $buku->TahunTerbit }}" class="w-full border-gray-300 rounded" required>
                    </div>
                    
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Perbarui Buku</button>
                    <a href="{{ route('buku.index') }}" class="ml-2 text-gray-600">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>