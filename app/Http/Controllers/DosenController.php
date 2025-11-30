<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::orderBy('nama')->get();
        return view('admin.dosens.index', compact('dosens'));
    }

    public function create()
    {
        return view('admin.dosens.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:255|unique:dosens,nip',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:50',
        ]);

        Dosen::create($data);
        return redirect()->route('admin.dosens.index')->with('success','Dosen berhasil ditambahkan');
    }

    public function edit(Dosen $dosen)
    {
        return view('admin.dosens.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:255|unique:dosens,nip,' . $dosen->id,
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:50',
        ]);

        $dosen->update($data);
        return redirect()->route('admin.dosens.index')->with('success','Dosen berhasil diperbarui');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();
        return redirect()->route('admin.dosens.index')->with('success','Dosen berhasil dihapus');
    }
}

