<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PerlengkapanResource;
use App\Models\Perlengkapan;
use Illuminate\Http\Request;

class PerlengkapanApiController extends Controller
{
    public function index()
    {
        return PerlengkapanResource::collection(
            Perlengkapan::all()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'merek' => 'nullable|string|max:80',
            'kategori' => 'required|string|max:50',
            'kondisi' => 'required|string|max:30',
            'tarif' => 'required|integer|min:0',
            'stok_tersedia' => 'nullable|integer|min:0',
            'stok_disewa' => 'nullable|integer|min:0',
        ]);

        $data['stok_tersedia'] = $data['stok_tersedia'] ?? 1;
        $data['stok_disewa'] = $data['stok_disewa'] ?? 0;

        $perlengkapan = Perlengkapan::create($data);

        return (new PerlengkapanResource($perlengkapan))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Perlengkapan $perlengkapan)
    {
        return new PerlengkapanResource($perlengkapan);
    }

    public function update(Request $request, Perlengkapan $perlengkapan)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'merek' => 'nullable|string|max:80',
            'kategori' => 'required|string|max:50',
            'kondisi' => 'required|string|max:30',
            'tarif' => 'required|integer|min:0',
            'stok_tersedia' => 'nullable|integer|min:0',
            'stok_disewa' => 'nullable|integer|min:0',
        ]);

        $perlengkapan->update($data);

        return new PerlengkapanResource($perlengkapan);
    }

    public function destroy(Perlengkapan $perlengkapan)
    {
        $perlengkapan->delete();

        return response()->noContent();
    }
}
