<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;

class LandingController extends Controller
{
    public function index()
    {
        $dosens = Dosen::all();
        $mahasiswas = Mahasiswa::with(['kelas','stambuk'])->get();
        $mataKuliah = MataKuliah::with('dosen')->get();

        return view('landing', compact('dosens', 'mahasiswas', 'mataKuliah'));
    }
}
