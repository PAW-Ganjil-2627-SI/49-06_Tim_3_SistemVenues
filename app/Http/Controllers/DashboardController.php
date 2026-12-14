<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\Instruktur;
use App\Models\Lapangan;
use App\Models\Member;
use App\Models\Perlengkapan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalLapangan' => Lapangan::count(),
            'totalUnitAlat' => (int) Perlengkapan::sum('stok_tersedia'),
            'totalMemberAktif' => Member::where('status', 'Aktif')->count(),
            'totalInstrukturAktif' => Instruktur::where('status', 'Aktif')->count(),
            'lapanganTerkini' => Lapangan::orderBy('id')->take(2)->get(),
            'alatTerkini' => Perlengkapan::orderBy('id')->take(2)->get(),
            'memberTerkini' => Member::orderBy('id')->take(2)->get(),
            'instrukturTerkini' => Instruktur::orderBy('id')->take(2)->get(),
        ]);
=======
use Illuminate\Http\Request;
use App\Models\Pelatih;

class DashboardController extends Controller
{
    public function index() {
        $totalPelatih = Pelatih::count();
        $pelatihAktif = Pelatih::where('status', 'Tersedia')->get();
        $totalPelatihAktif = $pelatihAktif->count();

        return view('dashboard', ['totalPelatih'=> $totalPelatih, 'pelatihAktif'=> $pelatihAktif, 'totalPelatihAktif'=> $totalPelatihAktif]);
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
    }
}
