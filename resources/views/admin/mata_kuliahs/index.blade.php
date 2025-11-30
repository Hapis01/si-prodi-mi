@extends('layouts.app')

@section('title','Manajemen Mata Kuliah - Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Manajemen Mata Kuliah</h4>
    <a href="{{ route('admin.mata-kuliahs.create') }}" class="btn btn-accent">Tambah Mata Kuliah</a>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="card card-animate p-3">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Dosen</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($mataKuliah as $mk)
                <tr>
                    <td>{{ $mk->kode_mk }}</td>
                    <td>{{ $mk->nama_mk }}</td>
                    <td>{{ $mk->sks }}</td>
                    <td>{{ optional($mk->dosen)->nama ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.mata-kuliahs.edit', $mk) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.mata-kuliahs.destroy', $mk) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mata kuliah ini?');">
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
