<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Kelas;
use App\Models\Stambuk;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::with(['kelas','stambuk'])->orderBy('nama')->get();
        return view('admin.mahasiswas.index', compact('mahasiswas'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $stambuks = Stambuk::orderBy('tahun')->get();
        return view('admin.mahasiswas.create', compact('kelas','stambuks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:255|unique:mahasiswas,nim',
            'email' => 'nullable|email|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'stambuk_id' => 'required|exists:stambuks,id',
        ]);

        Mahasiswa::create($data);
        return redirect()->route('admin.mahasiswas.index')->with('success','Mahasiswa berhasil ditambahkan');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $stambuks = Stambuk::orderBy('tahun')->get();
        return view('admin.mahasiswas.edit', compact('mahasiswa','kelas','stambuks'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:255|unique:mahasiswas,nim,' . $mahasiswa->id,
            'email' => 'nullable|email|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'stambuk_id' => 'required|exists:stambuks,id',
        ]);

        $mahasiswa->update($data);
        return redirect()->route('admin.mahasiswas.index')->with('success','Mahasiswa berhasil diperbarui');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect()->route('admin.mahasiswas.index')->with('success','Mahasiswa berhasil dihapus');
    }
}

