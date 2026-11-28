<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelatih;
use App\Http\Resources\PelatihResource;
use Illuminate\Http\Request;

class PelatihController extends Controller
{
    public function index()
    {
        return PelatihResource::collection(Pelatih::all());
    }
    public function store(Request $request)
    {
        return new PelatihResource(Pelatih::create($request->all()));
    }
    public function show(Pelatih $pelatih)
    {
        return new PelatihResource($pelatih);
    }
    public function update(Request $request, Pelatih $pelatih)
    {
        $pelatih->update($request->all());
        return new PelatihResource($pelatih);
    }
    public function destroy(Pelatih $pelatih)
    {
        $pelatih->delete();
        return response()->noContent();
    }
}
