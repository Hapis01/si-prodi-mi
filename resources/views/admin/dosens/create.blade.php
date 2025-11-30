@extends('layouts.app')

@section('title','Tambah Dosen - Admin')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.dosens.index') }}" class="btn btn-outline-secondary">&larr; Kembali</a>
</div>

@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

<div class="card card-animate p-3">
    <form method="POST" action="{{ route('admin.dosens.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">NIP</label>
            <input type="text" name="nip" class="form-control" value="{{ old('nip') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">No HP</label>
            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}">
        </div>
        <div class="d-grid">
            <button class="btn btn-accent">Simpan</button>
        </div>
    </form>
</div>

@endsection
