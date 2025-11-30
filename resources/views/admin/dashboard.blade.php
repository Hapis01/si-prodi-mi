@extends('layouts.app')

@section('title','Dashboard Admin - SI Prodi MI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">Dashboard Admin</h3>
        <div class="text-muted small">Selamat datang, {{ auth()->user()->name ?? auth()->user()->email }}</div>
    </div>
    <div>
        <a href="{{ route('landing') }}" class="btn btn-outline-secondary btn-sm me-2">Lihat Situs</a>
        <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf<button class="btn btn-danger btn-sm">Logout</button></form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card p-3 card-animate">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Dosen</div>
                    <div class="h4 counter" data-target="{{ $dosens->count() }}">0</div>
                </div>
                <div class="fs-1 text-primary">👩‍🏫</div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <a href="{{ route('admin.dosens.index') }}" class="btn btn-sm btn-outline-primary">Kelola Dosen</a>
                <a href="{{ route('admin.dosens.create') }}" class="btn btn-sm btn-accent">Tambah Dosen</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 card-animate">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Mahasiswa</div>
                    <div class="h4 counter" data-target="{{ $mahasiswas->count() }}">0</div>
                </div>
                <div class="fs-1 text-success">🎓</div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <a href="{{ route('admin.mahasiswas.index') }}" class="btn btn-sm btn-outline-primary">Kelola Mahasiswa</a>
                <a href="{{ route('admin.mahasiswas.create') }}" class="btn btn-sm btn-accent">Tambah Mahasiswa</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 card-animate">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Mata Kuliah</div>
                    <div class="h4 counter" data-target="{{ $mataKuliah->count() }}">0</div>
                </div>
                <div class="fs-1 text-warning">📚</div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <a href="{{ route('admin.mata-kuliahs.index') }}" class="btn btn-sm btn-outline-primary">Kelola Mata Kuliah</a>
                <a href="{{ route('admin.mata-kuliahs.create') }}" class="btn btn-sm btn-accent">Tambah Mata Kuliah</a>
            </div>
        </div>
    </div>
</div>

<div class="row gy-4">
    <div class="col-lg-6">
        <div class="card p-3 card-animate">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0">Daftar Dosen (Preview)</h5>
                <a href="{{ route('admin.dosens.index') }}" class="small">Lihat semua</a>
            </div>
            @include('partials.dosen_table', ['dosens' => $dosens->take(6)])
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-3 card-animate">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0">Daftar Mahasiswa (Preview)</h5>
                <a href="{{ route('admin.mahasiswas.index') }}" class="small">Lihat semua</a>
            </div>
            @include('partials.mahasiswa_table', ['mahasiswas' => $mahasiswas->take(6)])
        </div>
    </div>

    <div class="col-12">
        <div class="card p-3 card-animate">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0">Daftar Mata Kuliah (Preview)</h5>
                <a href="{{ route('admin.mata-kuliahs.index') }}" class="small">Lihat semua</a>
            </div>
            @include('partials.mata_kuliah_table', ['mataKuliah' => $mataKuliah->take(8)])
        </div>
    </div>
</div>

@endsection
