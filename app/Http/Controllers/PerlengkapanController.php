<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Perlengkapan;
use Illuminate\Http\Request;

class PerlengkapanController extends Controller
{
    public function index()
    {
        $data = Perlengkapan::with('lapangan')
            ->orderByRaw('lapangan_id IS NULL DESC')
            ->orderBy('id')
            ->paginate(12);

        return view('perlengkapan.index', compact('data'));
    }

    public function create()
    {
        $lapangans = Lapangan::orderBy('nama')->get();

        return view('perlengkapan.create', compact('lapangans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lapangan_id' => 'nullable|exists:lapangan,id',
            'nama' => 'required|string|max:100',
            'merek' => 'nullable|string|max:80',
            'kategori' => 'required|string|max:50',
            'kondisi' => 'required|string|max:30',
            'tarif' => 'required|numeric|min:0',
            'stok_tersedia' => 'nullable|integer|min:0',
            'stok_disewa' => 'nullable|integer|min:0',
        ]);

        $validated['stok_tersedia'] = $validated['stok_tersedia'] ?? 1;
        $validated['stok_disewa'] = $validated['stok_disewa'] ?? 0;

        Perlengkapan::create($validated);

        return redirect()->route('perlengkapan.index')
            ->with('success', 'Data alat & perlengkapan berhasil ditambahkan.');
    }

    public function edit(Perlengkapan $perlengkapan)
    {
        $lapangans = Lapangan::orderBy('nama')->get();

        return view('perlengkapan.edit', compact('perlengkapan', 'lapangans'));
    }

    public function update(Request $request, Perlengkapan $perlengkapan)
    {
        $validated = $request->validate([
            'lapangan_id' => 'nullable|exists:lapangan,id',
            'nama' => 'required|string|max:100',
            'merek' => 'nullable|string|max:80',
            'kategori' => 'required|string|max:50',
            'kondisi' => 'required|string|max:30',
            'tarif' => 'required|numeric|min:0',
            'stok_tersedia' => 'nullable|integer|min:0',
            'stok_disewa' => 'nullable|integer|min:0',
        ]);

        $validated['stok_tersedia'] = $validated['stok_tersedia'] ?? $perlengkapan->stok_tersedia ?? 1;
        $validated['stok_disewa'] = $validated['stok_disewa'] ?? $perlengkapan->stok_disewa ?? 0;

        $perlengkapan->update($validated);

        return redirect()->route('perlengkapan.index')
            ->with('success', 'Data alat & perlengkapan berhasil diperbarui.');
    }

    public function destroy(Perlengkapan $perlengkapan)
    {
        $perlengkapan->delete();

        return redirect()->route('perlengkapan.index')
            ->with('success', 'Data alat & perlengkapan berhasil dihapus.');
    }
}
