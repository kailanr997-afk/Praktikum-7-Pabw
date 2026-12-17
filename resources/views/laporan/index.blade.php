<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Laporan Banjir
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Foto</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelapor</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi & Kecamatan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tinggi Air</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($laporans as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="Bukti" class="w-16 h-16 object-cover rounded">
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="font-medium text-gray-900">{{ $item->nama_pelapor }}</div>
                                    <div class="text-gray-500">{{ $item->no_hp }}</div>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <div>{{ $item->lokasi }}</div>
                                    <div class="text-gray-500">Kec. {{ $item->kecamatan }}</div>
                                </td>
                                <td class="px-4 py-3 text-sm">{{ $item->tinggi_air }} cm</td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full
                                        @if($item->status == 'Menunggu') bg-yellow-100 text-yellow-800
                                        @elseif($item->status == 'Diproses') bg-blue-100 text-blue-800
                                        @else bg-green-100 text-green-800 @endif">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm space-x-2">
                                    <a href="{{ route('laporan.show', $item) }}" class="text-blue-600 hover:underline">Detail</a>
                                    <a href="{{ route('laporan.edit', $item) }}" class="text-yellow-600 hover:underline">Edit</a>
                                    <form action="{{ route('laporan.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini beserta fotonya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada laporan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $laporans->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>