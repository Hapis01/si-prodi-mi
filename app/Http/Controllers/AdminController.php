<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;

class AdminController extends Controller
{
    public function dashboard()
    {
        $dosens = Dosen::all();
        $mahasiswas = Mahasiswa::with(['kelas','stambuk'])->get();
        $mataKuliah = MataKuliah::with('dosen')->get();

        return view('admin.dashboard', compact('dosens', 'mahasiswas', 'mataKuliah'));
    }
}

