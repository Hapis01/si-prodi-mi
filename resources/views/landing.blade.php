@extends('layouts.app')

@section('title','Beranda - SI Prodi MI')

@section('content')
<section class="hero p-4 rounded-3 mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3">Sistem Informasi Program Studi Manajemen Informatika</h1>
            <p class="text-muted">Menampilkan daftar dosen aktif, mahasiswa, dan mata kuliah.</p>
        </div>
        <div class="text-end">
            {{-- Login admin button removed from hero per request --}}
        </div>
    </div>
</section>

<div class="row gy-4">
    <div class="col-lg-6">
        <div class="card p-3 card-animate">
            <h5 class="mb-3">Daftar Dosen Aktif</h5>
            @include('partials.dosen_table', ['dosens' => $dosens])
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-3 card-animate">
            <h5 class="mb-3">Daftar Mata Kuliah</h5>
            @include('partials.mata_kuliah_table', ['mataKuliah' => $mataKuliah])
        </div>
    </div>

    <div class="col-12">
        <div class="card p-3 card-animate">
            <h5 class="mb-3">Daftar Mahasiswa</h5>
            @include('partials.mahasiswa_table', ['mahasiswas' => $mahasiswas])
        </div>
    </div>
</div>

@endsection
