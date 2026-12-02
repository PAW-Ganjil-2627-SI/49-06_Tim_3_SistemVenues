<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => true,
            'message' => 'Daftar data lapangan',
            'data' => Lapangan::latest()->get(),
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'string', 'max:100'],
            'panjang' => ['required', 'numeric', 'min:0.01'],
            'lebar' => ['required', 'numeric', 'min:0.01'],
            'status' => ['required', 'string', 'max:100'],
        ]);

        $lapangan = Lapangan::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data lapangan berhasil ditambahkan',
            'data' => $lapangan,
        ], 201);
    }

    public function show($id)
    {
        $lapangan = Lapangan::find($id);

        if (! $lapangan) {
            return response()->json([
                'status' => false,
                'message' => 'Data lapangan tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail data lapangan',
            'data' => $lapangan,
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $lapangan = Lapangan::find($id);

        if (! $lapangan) {
            return response()->json([
                'status' => false,
                'message' => 'Data lapangan tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'string', 'max:100'],
            'panjang' => ['required', 'numeric', 'min:0.01'],
            'lebar' => ['required', 'numeric', 'min:0.01'],
            'status' => ['required', 'string', 'max:100'],
        ]);

        $lapangan->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data lapangan berhasil diperbarui',
            'data' => $lapangan,
        ], 200);
    }

    public function destroy($id)
    {
        $lapangan = Lapangan::find($id);

        if (! $lapangan) {
            return response()->json([
                'status' => false,
                'message' => 'Data lapangan tidak ditemukan',
            ], 404);
        }

        $lapangan->delete();

        return response()->json(null, 204);
    }
}