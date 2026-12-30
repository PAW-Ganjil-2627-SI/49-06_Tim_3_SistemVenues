<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pelatih;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::with('pelatih')->get();
        $pelatihs = Pelatih::withCount('pelanggans')->get();

        return view('pelanggan.home', compact('pelanggan', 'pelatihs'));
    }

    public function create()
    {
        $pelatihs = Pelatih::all();

        return view('pelanggan.tambah-pelanggan', compact('pelatihs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:pelanggan,email',
            'telepon' => 'required',
            'alamat' => 'required',
            'level_member' => 'required',
            'pelatih_id' => 'nullable|exists:pelatih,id',
        ]);

        Pelanggan::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'level_member' => $request->level_member,
            'pelatih_id' => $request->pelatih_id,
            'dibuat_pada' => now(),
        ]);

        return redirect('/pelanggan')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelatihs = Pelatih::all();

        return view('pelanggan.edit-pelanggan', compact('pelanggan', 'pelatihs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:pelanggan,email,' . $id,
            'telepon' => 'required',
            'alamat' => 'required',
            'level_member' => 'required',
            'pelatih_id' => 'nullable|exists:pelatih,id',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'level_member' => $request->level_member,
            'pelatih_id' => $request->pelatih_id,
        ]);

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus!');
    }
}
