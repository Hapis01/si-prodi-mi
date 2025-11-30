@extends('layouts.app')

@section('title','Edit Mahasiswa - Admin')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.mahasiswas.index') }}" class="btn btn-outline-secondary">&larr; Kembali</a>
</div>

@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

<div class="card card-animate p-3">
    <form method="POST" action="{{ route('admin.mahasiswas.update', $mahasiswa) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $mahasiswa->nama) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" class="form-control" value="{{ old('nim', $mahasiswa->nim) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $mahasiswa->email) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <select name="kelas_id" class="form-control" required>
                <option value="">Pilih Kelas</option>
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}" {{ $k->id == $mahasiswa->kelas_id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Stambuk</label>
            <select name="stambuk_id" class="form-control" required>
                <option value="">Pilih Stambuk</option>
                @foreach($stambuks as $s)
                    <option value="{{ $s->id }}" {{ $s->id == $mahasiswa->stambuk_id ? 'selected' : '' }}>{{ $s->tahun }} ({{ $s->kode }})</option>
                @endforeach
            </select>
        </div>
        <div class="d-grid">
            <button class="btn btn-accent">Perbarui</button>
        </div>
    </form>
</div>

@endsection
