<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::latest()->get();
        return view('lapangan.index', compact('lapangans'));
        $rekap = Pelatih;;WithCount('lapangans')
        ->orderByDesc('lapangans_count')
         ->get();
         compact('lapangans', 'pelatihs', 'rekap');

    }

    public function store(Request $request)
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Hanya admin yang dapat menambah data lapangan.');
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'string', 'max:100'],
            'panjang' => ['required', 'numeric', 'min:0.01'],
            'lebar' => ['required', 'numeric', 'min:0.01'],
            'status' => ['required', 'string', 'max:100'],
        ]);

        Lapangan::create($validated);

        return redirect()
            ->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil disimpan.');
    }

    public function edit(Lapangan $lapangan)
    {
        return view('lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'string', 'max:100'],
            'panjang' => ['required', 'numeric', 'min:0.01'],
            'lebar' => ['required', 'numeric', 'min:0.01'],
            'status' => ['required', 'string', 'max:100'],
        ]);

        $lapangan->update($validated);

        return redirect()
            ->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy(Lapangan $lapangan)
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Hanya admin yang dapat menghapus data lapangan.');
        }

        $lapangan->delete();

        return redirect()
            ->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }
}