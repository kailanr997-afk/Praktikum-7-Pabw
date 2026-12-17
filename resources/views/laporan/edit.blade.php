<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Laporan Banjir
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('laporan.update', $laporan) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Pelapor</label>
                        <input type="text" name="nama_pelapor" value="{{ old('nama_pelapor', $laporan->nama_pelapor) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        @error('nama_pelapor') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">No. HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $laporan->no_hp) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                            <input type="text" name="lokasi" value="{{ old('lokasi', $laporan->lokasi) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                            @error('lokasi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
                            <input type="text" name="kecamatan" value="{{ old('kecamatan', $laporan->kecamatan) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                            @error('kecamatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tinggi Air (cm)</label>
                            <input type="number" name="tinggi_air" value="{{ old('tinggi_air', $laporan->tinggi_air) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                            @error('tinggi_air') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status Penanganan</label>
                            <select name="status" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                                <option value="Menunggu" {{ old('status', $laporan->status) == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="Diproses" {{ old('status', $laporan->status) == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="Selesai" {{ old('status', $laporan->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                        <textarea name="keterangan" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md p-2">{{ old('keterangan', $laporan->keterangan) }}</textarea>
                        @error('keterangan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Foto Saat Ini</label>
                        <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Lama" class="w-32 h-32 object-cover rounded mt-1 mb-2">
                        <label class="block text-sm font-medium text-gray-700">Ganti Foto (Opsional, JPG/JPEG/PNG maks. 2 MB)</label>
                        <input type="file" name="foto" accept=".jpg,.jpeg,.png" class="mt-1 block w-full text-sm text-gray-500">
                        @error('foto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex space-x-3 pt-2">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Simpan Perubahan</button>
                        <a href="{{ route('laporan.index') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded text-sm">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>