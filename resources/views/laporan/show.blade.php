<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Laporan Banjir
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Banjir" class="w-full max-h-96 object-cover rounded">

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><span class="font-semibold">Nama Pelapor:</span> {{ $laporan->nama_pelapor }}</div>
                    <div><span class="font-semibold">No. HP:</span> {{ $laporan->no_hp }}</div>
                    <div><span class="font-semibold">Lokasi:</span> {{ $laporan->lokasi }}</div>
                    <div><span class="font-semibold">Kecamatan:</span> {{ $laporan->kecamatan }}</div>
                    <div><span class="font-semibold">Tinggi Air:</span> {{ $laporan->tinggi_air }} cm</div>
                    <div><span class="font-semibold">Status:</span> {{ $laporan->status }}</div>
                </div>

                <div class="text-sm">
                    <span class="font-semibold">Keterangan:</span>
                    <p class="mt-1 text-gray-700">{{ $laporan->keterangan }}</p>
                </div>

                <div class="pt-4 flex space-x-3">
                    <a href="{{ route('laporan.edit', $laporan) }}" class="bg-yellow-500 text-white px-4 py-2 rounded text-sm">Edit / Ubah Status</a>
                    <a href="{{ route('laporan.index') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded text-sm">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>