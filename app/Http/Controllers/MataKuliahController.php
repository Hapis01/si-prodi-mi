<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataKuliah;
use App\Models\Dosen;

class MataKuliahController extends Controller
{
    public function index()
    {
        $mataKuliah = MataKuliah::with('dosen')->orderBy('nama_mk')->get();
        return view('admin.mata_kuliahs.index', compact('mataKuliah'));
    }

    public function create()
    {
        $dosens = Dosen::orderBy('nama')->get();
        return view('admin.mata_kuliahs.create', compact('dosens'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_mk' => 'required|string|max:50|unique:mata_kuliahs,kode_mk',
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:0',
            'dosen_id' => 'required|exists:dosens,id',
        ]);

        MataKuliah::create($data);
        return redirect()->route('admin.mata-kuliahs.index')->with('success','Mata Kuliah berhasil ditambahkan');
    }

    public function edit(MataKuliah $mata_kuliah)
    {
        $dosens = Dosen::orderBy('nama')->get();
        return view('admin.mata_kuliahs.edit', ['mata_kuliah' => $mata_kuliah, 'dosens' => $dosens]);
    }

    public function update(Request $request, MataKuliah $mata_kuliah)
    {
        $data = $request->validate([
            'kode_mk' => 'required|string|max:50|unique:mata_kuliahs,kode_mk,' . $mata_kuliah->id,
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:0',
            'dosen_id' => 'required|exists:dosens,id',
        ]);

        $mata_kuliah->update($data);
        return redirect()->route('admin.mata-kuliahs.index')->with('success','Mata Kuliah berhasil diperbarui');
    }

    public function destroy(MataKuliah $mata_kuliah)
    {
        $mata_kuliah->delete();
        return redirect()->route('admin.mata-kuliahs.index')->with('success','Mata Kuliah berhasil dihapus');
    }
}

