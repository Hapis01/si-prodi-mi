<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SI Prodi MI')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--accent:#4f46e5}
        body{font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial}
        .card-animate{transform:translateY(8px);opacity:0;transition:all .45s cubic-bezier(.2,.9,.2,1)}
        .card-animate.show{transform:none;opacity:1}
        .fade-in{animation:fadeIn .6s ease both}
        @keyframes fadeIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
        .table-hover tbody tr:hover{background:rgba(79,70,229,0.04)}
        .hero{background:linear-gradient(90deg, rgba(79,70,229,0.08), rgba(79,70,229,0.02))}
        .btn-accent{background:var(--accent);color:#fff;border:none}
        .btn-accent:hover{background:#3b33b8}
    </style>
    @stack('head')
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('landing') }}">
                <img src="{{ asset('assets/images/logo1.png') }}" alt="SI Prodi MI" height="56" style="max-height:56px;" class="d-inline-block align-text-top me-2">
                <span class="visually-hidden">SI Prodi MI</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item me-3">
                        <a class="nav-link" href="{{ route('landing') }}">Home</a>
                    </li>
                    @auth
                        <li class="nav-item me-2">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-secondary btn-sm">Logout</button></form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-accent btn-sm" href="{{ route('login') }}">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-5">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="text-center py-4 text-muted small">
        &copy; {{ date('Y') }} SI Prodi MI — Simple information system
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add show class to animate cards after load
        document.addEventListener('DOMContentLoaded', function(){
            document.querySelectorAll('.card-animate').forEach(function(el){setTimeout(function(){el.classList.add('show')}, 80)});
            // Simple counter animation for elements with .counter
            document.querySelectorAll('.counter').forEach(function(el){
                const target = parseInt(el.getAttribute('data-target') || '0', 10);
                if (!target) return;
                let current = 0;
                const step = Math.ceil(target / 60);
                const timer = setInterval(function(){
                    current += step;
                    if (current >= target) { el.textContent = target; clearInterval(timer); }
                    else { el.textContent = current; }
                }, 12);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
