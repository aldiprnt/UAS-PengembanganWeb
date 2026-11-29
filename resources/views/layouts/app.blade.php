<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UAS Pengembangan Web')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">UAS Pengembangan Web</a>
            <div class="d-flex gap-2">
                <a href="{{ url('/aldi') }}"
                   class="btn btn-sm {{ request()->is('aldi*') ? 'btn-light fw-semibold' : 'btn-outline-light' }}"
                   @if (request()->is('aldi*')) aria-current="page" @endif>Biodata Aldi</a>
                <a href="{{ url('/biodata') }}"
                   class="btn btn-sm {{ request()->is('biodata*') ? 'btn-light fw-semibold' : 'btn-outline-light' }}"
                   @if (request()->is('biodata*')) aria-current="page" @endif>Biodata Weda</a>
                <a href="{{ url('/dwi') }}"
                   class="btn btn-sm {{ request()->is('dwi*') ? 'btn-light fw-semibold' : 'btn-outline-light' }}"
                   @if (request()->is('dwi*')) aria-current="page" @endif>Biodata dwi</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @yield('content')
    </div>
</body>
</html>
