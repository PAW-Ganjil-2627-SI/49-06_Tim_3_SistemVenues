<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index()
    {
<<<<<<< HEAD
        $data = Lapangan::orderBy('id')->paginate(12);

        return view('lapangan.index', compact('data'));
    }

    public function create()
    {
        return view('lapangan.create');
=======
        $lapangans = Lapangan::latest()->get();
        return view('lapangan.index', compact('lapangans'));
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
    }

    public function store(Request $request)
    {
<<<<<<< HEAD
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'jenis_permukaan' => 'required|string|max:80',
            'ukuran' => 'required|string|max:80',
            'status' => 'required|in:Tersedia,Digunakan,Perawatan',
            'tarif_per_jam' => 'required|integer|min:0',
=======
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
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
        ]);

        Lapangan::create($validated);

<<<<<<< HEAD
        return redirect()->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil ditambahkan.');
=======
        return redirect()
            ->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil disimpan.');
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
    }

    public function edit(Lapangan $lapangan)
    {
        return view('lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        $validated = $request->validate([
<<<<<<< HEAD
            'nama' => 'required|string|max:120',
            'jenis_permukaan' => 'required|string|max:80',
            'ukuran' => 'required|string|max:80',
            'status' => 'required|in:Tersedia,Digunakan,Perawatan',
            'tarif_per_jam' => 'required|integer|min:0',
=======
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'string', 'max:100'],
            'panjang' => ['required', 'numeric', 'min:0.01'],
            'lebar' => ['required', 'numeric', 'min:0.01'],
            'status' => ['required', 'string', 'max:100'],
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
        ]);

        $lapangan->update($validated);

<<<<<<< HEAD
        return redirect()->route('lapangan.index')
=======
        return redirect()
            ->route('lapangan.index')
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy(Lapangan $lapangan)
    {
<<<<<<< HEAD
        $lapangan->delete();

        return redirect()->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }
}
=======
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Hanya admin yang dapat menghapus data lapangan.');
        }

        $lapangan->delete();

        return redirect()
            ->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }
}
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
