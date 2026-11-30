<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UAS Pengembangan Web')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-clean-white {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .nav-pill-light {
            border: 1px solid #cbd5e1;
            color: #475569;
            background: #f8fafc;
            transition: all 0.2s ease;
        }
        .nav-pill-light:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-light navbar-clean-white mb-4 py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark" href="{{ url('/') }}">UAS Pengembangan Web</a>
            <div class="d-flex gap-2">
                <a href="{{ url('/aldi') }}"
                   class="btn btn-sm {{ request()->is('aldi*') ? 'btn-dark text-white fw-semibold shadow-sm' : 'nav-pill-light' }}"
                   @if (request()->is('aldi*')) aria-current="page" @endif>Biodata Aldi</a>
                <a href="{{ url('/biodata') }}"
                   class="btn btn-sm {{ request()->is('biodata*') ? 'btn-dark text-white fw-semibold shadow-sm' : 'nav-pill-light' }}"
                   @if (request()->is('biodata*')) aria-current="page" @endif>Biodata Weda</a>
                <a href="{{ url('/dwi') }}"
                   class="btn btn-sm {{ request()->is('dwi*') ? 'btn-dark text-white fw-semibold shadow-sm' : 'nav-pill-light' }}"
                   @if (request()->is('dwi*')) aria-current="page" @endif>Biodata Dwi</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>