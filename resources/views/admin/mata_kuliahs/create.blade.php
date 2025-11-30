@extends('layouts.app')

@section('title','Tambah Mata Kuliah - Admin')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.mata-kuliahs.index') }}" class="btn btn-outline-secondary">&larr; Kembali</a>
</div>

@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

<div class="card card-animate p-3">
    <form method="POST" action="{{ route('admin.mata-kuliahs.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Kode MK</label>
            <input type="text" name="kode_mk" class="form-control" value="{{ old('kode_mk') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Mata Kuliah</label>
            <input type="text" name="nama_mk" class="form-control" value="{{ old('nama_mk') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">SKS</label>
            <input type="number" name="sks" class="form-control" value="{{ old('sks', 3) }}" min="0" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Dosen</label>
            <select name="dosen_id" class="form-control" required>
                <option value="">Pilih Dosen</option>
                @foreach($dosens as $d)
                    <option value="{{ $d->id }}">{{ $d->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="d-grid">
            <button class="btn btn-accent">Simpan</button>
        </div>
    </form>
</div>

@endsection
