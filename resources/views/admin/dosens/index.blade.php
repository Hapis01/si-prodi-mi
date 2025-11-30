@extends('layouts.app')

@section('title','Manajemen Dosen - Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Manajemen Dosen</h4>
    <a href="{{ route('admin.dosens.create') }}" class="btn btn-accent">Tambah Dosen</a>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="card card-animate p-3">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($dosens as $dosen)
                <tr>
                    <td>{{ $dosen->nama }}</td>
                    <td>{{ $dosen->nip }}</td>
                    <td>{{ $dosen->email }}</td>
                    <td>
                        <a href="{{ route('admin.dosens.edit', $dosen) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.dosens.destroy', $dosen) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus dosen ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted">Belum ada data</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
