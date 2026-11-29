<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | {{ config('app.name', 'Laravel') }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background: #f4f6f9; color: #1e293b; line-height: 1.6; padding: 32px 16px; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; border-radius: 14px; box-shadow: 0 10px 25px rgba(15,23,42,.08); overflow: hidden; }
        .header { background: linear-gradient(135deg, #0f172a, #1d4ed8); color: #fff; padding: 22px 32px; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .header h1 { font-size: 20px; }
        .header a { color: #fff; font-size: 13px; opacity: .9; }
        .body { padding: 24px 32px; }
        a { color: #1d4ed8; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .btn { display: inline-block; border: 0; cursor: pointer; font: inherit; font-size: 14px; font-weight: 600; padding: 8px 16px; border-radius: 8px; background: #1d4ed8; color: #fff; }
        .btn:hover { background: #1e40af; text-decoration: none; }
        .btn-light { background: #e2e8f0; color: #1e293b; }
        .btn-light:hover { background: #cbd5e1; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { padding: 4px 10px; font-size: 12px; }
        .alert { padding: 10px 14px; border-radius: 8px; font-size: 14px; margin-bottom: 16px; }
        .alert-ok { background: #dcfce7; color: #166534; }
        .alert-err { background: #fee2e2; color: #991b1b; }
        .alert-err ul { padding-left: 18px; }
        .toolbar { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        .toolbar form { display: flex; gap: 8px; }
        input[type=text], input[type=number], input[type=url], select, textarea { width: 100%; font: inherit; font-size: 14px; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: inherit; }
        .toolbar input[type=text] { width: 240px; }
        input:focus, select:focus, textarea:focus, .btn:focus-visible { outline: 2px solid #1d4ed8; outline-offset: 1px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        th { font-size: 12px; color: #64748b; }
        .aksi { white-space: nowrap; display: flex; gap: 6px; }
        .muted { color: #64748b; font-size: 12px; }
        .pager { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; font-size: 13px; color: #64748b; }
        .field { margin-bottom: 14px; }
        .field label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px; }
        .field .err { color: #b91c1c; font-size: 12px; margin-top: 2px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        @media (max-width: 560px) { .row { grid-template-columns: 1fr; } .body, .header { padding-left: 18px; padding-right: 18px; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>@yield('judul_halaman')</h1>
            <a href="{{ route('biodata.index') }}">Kembali ke Biodata</a>
        </div>
        <div class="body">
            @if (session('sukses'))
                <div class="alert alert-ok">{{ session('sukses') }}</div>
            @endif
            @yield('konten')
        </div>
    </div>
</body>
</html>