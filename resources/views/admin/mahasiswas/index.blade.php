@extends('layouts.app')

@section('title','Manajemen Mahasiswa - Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Manajemen Mahasiswa</h4>
    <a href="{{ route('admin.mahasiswas.create') }}" class="btn btn-accent">Tambah Mahasiswa</a>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="card card-animate p-3">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Stambuk</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($mahasiswas as $m)
                <tr>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->nim }}</td>
                    <td>{{ optional($m->stambuk)->tahun ?? optional($m->stambuk)->kode }}</td>
                    <td>{{ optional($m->kelas)->nama_kelas }}</td>
                    <td>
                        <a href="{{ route('admin.mahasiswas.edit', $m) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.mahasiswas.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mahasiswa ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">Belum ada data</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
