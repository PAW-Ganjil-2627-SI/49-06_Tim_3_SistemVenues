<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index()
    {
        $data = Lapangan::orderBy('id')->paginate(12);

        return view('lapangan.index', compact('data'));
    }

    public function create()
    {
        return view('lapangan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'jenis_permukaan' => 'required|string|max:80',
            'ukuran' => 'required|string|max:80',
            'status' => 'required|in:Tersedia,Digunakan,Perawatan',
            'tarif_per_jam' => 'required|integer|min:0',
        ]);

        Lapangan::create($validated);

        return redirect()->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil ditambahkan.');
    }

    public function edit(Lapangan $lapangan)
    {
        return view('lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'jenis_permukaan' => 'required|string|max:80',
            'ukuran' => 'required|string|max:80',
            'status' => 'required|in:Tersedia,Digunakan,Perawatan',
            'tarif_per_jam' => 'required|integer|min:0',
        ]);

        $lapangan->update($validated);

        return redirect()->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy(Lapangan $lapangan)
    {
        $lapangan->delete();

        return redirect()->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }
}
