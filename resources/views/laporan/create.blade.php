<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaporBanjir - BPBD Kabupaten Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10 px-4">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-blue-700">LaporBanjir</h1>
                <p class="text-sm text-gray-600">BPBD Kabupaten Bandung</p>
            </div>
            <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:underline">Login Petugas</a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Pelapor</label>
                <input type="text" name="nama_pelapor" value="{{ old('nama_pelapor') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                @error('nama_pelapor') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">No. HP / WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Lokasi / Jalan / Kampung</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    @error('lokasi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
                    <input type="text" name="kecamatan" value="{{ old('kecamatan') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    @error('kecamatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tinggi Air (cm)</label>
                <input type="number" name="tinggi_air" value="{{ old('tinggi_air') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                @error('tinggi_air') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Keterangan Kondisi</label>
                <textarea name="keterangan" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md p-2">{{ old('keterangan') }}</textarea>
                @error('keterangan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Foto Bukti Banjir (JPG/JPEG/PNG, maks. 2 MB)</label>
                <input type="file" name="foto" accept=".jpg,.jpeg,.png" class="mt-1 block w-full text-sm text-gray-500">
                @error('foto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 font-medium">
                Kirim Laporan
            </button>
        </form>
    </div>
</body>
</html>