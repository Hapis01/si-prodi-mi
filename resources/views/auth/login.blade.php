@extends('layouts.app')

@section('title','Login - SI Prodi MI')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card p-4 card-animate shadow-sm">
            <div class="card-body">
                <div class="text-center mb-3">
                    <h4 class="card-title mb-1">SI Prodi MI</h4>
                    <div class="text-muted small">Masuk sebagai Admin</div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form id="loginForm" method="POST" action="{{ route('login.post') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>
                        <a href="{{ route('landing') }}" class="small">Kembali ke situs</a>
                    </div>

                    <div class="d-grid">
                        <button id="submitBtn" type="submit" class="btn btn-accent">
                            <span id="btnText">Masuk</span>
                            <span id="btnSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function(){
        const form = document.getElementById('loginForm');
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('btnSpinner');
        const btnText = document.getElementById('btnText');

        form.addEventListener('submit', function(e){
            // show spinner and disable form to prevent double submit
            btn.setAttribute('disabled','disabled');
            spinner.classList.remove('d-none');
            btnText.textContent = 'Memproses...';
        });
    })();
</script>
@endpush
@endsection
