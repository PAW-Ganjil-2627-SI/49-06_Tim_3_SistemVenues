<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;
use App\Models\Pelatih;

class InstructorController extends Controller
{
    public function index(Request $r) {

        $id = $r->query('lapangan_id');
        $listLapangan = Lapangan::orderBy('nama')->get();
        
        if ($id) {
            $dataPelatih = Pelatih::with('lapangan')->where('lapangan_id', $id)->get();
        } else {
            $dataPelatih = Pelatih::all();
        }
        return view('instructor.index', ['dataPelatih'=> $dataPelatih, 'listLapangan'=>$listLapangan]);
    }

    public function formPage($id = null) {
        $listLapangan = Lapangan::orderBy('nama')->get();

        if($id){
            $pelatih = Pelatih::findOrFail($id);
        } else {
            $pelatih = new Pelatih();
        }
        return view('instructor.form', ['pelatih'=> $pelatih, 'listLapangan'=>$listLapangan]);
    }

    public function storeNewInstructor(Request $request) {
        $pelatih = Pelatih::create($request->all());
        return redirect()->route('intructor')->with('success','Success create new an intructor');
    }

    public function updateInstructor(Request $request, $id) {
        $pelatih = Pelatih::findOrFail($id);
        $pelatih->update($request->all());
        return redirect()->route('intructor')->with('success','Success update new an intructor');
    }

    public function destroyInstructor($id) {
        Pelatih::destroy($id);
        return redirect()->route('intructor')->with('success','Success delete new an intructor');
    }
}
