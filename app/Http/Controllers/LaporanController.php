<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    // Daftar laporan untuk petugas (dengan pagination)
    public function index()
    {
        $laporans = Laporan::latest()->paginate(10);
        return view('laporan.index', compact('laporans'));
    }

    // Form pelaporan untuk warga (publik)
    public function create()
    {
        return view('laporan.create');
    }

    // Simpan laporan dari warga
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelapor' => 'required|string|max:255',
            'no_hp'        => 'required|string|max:20',
            'lokasi'       => 'required|string|max:255',
            'kecamatan'    => 'required|string|max:100',
            'tinggi_air'   => 'required|integer|min:1',
            'keterangan'   => 'required|string',
            'foto'         => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'foto.required' => 'Foto bukti banjir wajib diunggah.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format foto harus jpg, jpeg, atau png.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Simpan foto ke disk public (storage/app/public/laporan)
        $validated['foto'] = $request->file('foto')->store('laporan', 'public');
        $validated['status'] = 'Menunggu';

        Laporan::create($validated);

        return redirect()->route('laporan.create')
            ->with('success', 'Laporan banjir berhasil dikirim! Terima kasih atas laporannya.');
    }

    // Detail laporan untuk petugas
    public function show(Laporan $laporan)
    {
        return view('laporan.show', compact('laporan'));
    }

    // Form edit laporan untuk petugas
    public function edit(Laporan $laporan)
    {
        return view('laporan.edit', compact('laporan'));
    }

    // Update laporan (termasuk ganti foto & status)
    public function update(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'nama_pelapor' => 'required|string|max:255',
            'no_hp'        => 'required|string|max:20',
            'lokasi'       => 'required|string|max:255',
            'kecamatan'    => 'required|string|max:100',
            'tinggi_air'   => 'required|integer|min:1',
            'keterangan'   => 'required|string',
            'status'       => 'required|in:Menunggu,Diproses,Selesai',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Jika petugas mengunggah foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($laporan->foto && Storage::disk('public')->exists($laporan->foto)) {
                Storage::disk('public')->delete($laporan->foto);
            }
            $validated['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        $laporan->update($validated);

        return redirect()->route('laporan.index')
            ->with('success', 'Data laporan berhasil diperbarui.');
    }

    // Hapus laporan beserta fotonya
    public function destroy(Laporan $laporan)
    {
        if ($laporan->foto && Storage::disk('public')->exists($laporan->foto)) {
            Storage::disk('public')->delete($laporan->foto);
        }

        $laporan->delete();

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan dan foto bukti berhasil dihapus.');
    }
}