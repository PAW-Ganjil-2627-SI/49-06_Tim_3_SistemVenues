<?php

namespace App\Http\Controllers;

use App\Models\Instruktur;
use Illuminate\Http\Request;

class InstrukturController extends Controller
{
    public function index()
    {
        $data = Instruktur::orderBy('id')->paginate(12);

        return view('instruktur.index', compact('data'));
    }

    public function create()
    {
        return view('instruktur.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'lisensi' => 'nullable|string|max:50',
            'spesialisasi' => 'required|string|max:80',
            'jadwal' => 'nullable|string|max:80',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        Instruktur::create($validated);

        return redirect()->route('instruktur.index')
            ->with('success', 'Data instruktur berhasil ditambahkan.');
    }

    public function edit(Instruktur $instruktur)
    {
        return view('instruktur.edit', compact('instruktur'));
    }

    public function update(Request $request, Instruktur $instruktur)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'lisensi' => 'nullable|string|max:50',
            'spesialisasi' => 'required|string|max:80',
            'jadwal' => 'nullable|string|max:80',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $instruktur->update($validated);

        return redirect()->route('instruktur.index')
            ->with('success', 'Data instruktur berhasil diperbarui.');
    }

    public function destroy(Instruktur $instruktur)
    {
        $instruktur->delete();

        return redirect()->route('instruktur.index')
            ->with('success', 'Data instruktur berhasil dihapus.');
    }
}
