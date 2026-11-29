@extends('layouts.app')

@section('title', 'Biodata — ' . $biodata['nama_lengkap'])

@section('content')
<style>
    .weda { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; color: #1e293b; line-height: 1.6; }
    .weda h1, .weda h2, .weda p, .weda ul, .weda label { margin: 0; }
    .weda .weda-card { max-width: 820px; margin: 0 auto; background: #fff; border-radius: 14px; box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08); overflow: hidden; }
    .weda .header { background: linear-gradient(135deg, #0f172a, #1d4ed8); color: #fff; padding: 28px 32px; display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
    .weda .avatar { width: 68px; height: 68px; border-radius: 50%; background: rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 700; flex-shrink: 0; }
    .weda .header h1 { font-size: 24px; margin-bottom: 4px; }
    .weda .header p { font-size: 14px; opacity: .9; }
    .weda .section { padding: 24px 32px; border-bottom: 1px solid #e2e8f0; }
    .weda .section:last-child { border-bottom: none; }
    .weda .section h2 { font-size: 16px; text-transform: uppercase; letter-spacing: .04em; color: #1d4ed8; margin-bottom: 14px; }
    .weda .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 12px 20px; }
    .weda .info-item label { display: block; font-size: 12px; color: #64748b; font-weight: 600; }
    .weda .info-item span { font-size: 14px; font-weight: 500; }
    .weda ul.list { padding-left: 20px; }
    .weda ul.list li { margin-bottom: 8px; font-size: 14px; }
    .weda .item-card { padding: 12px 14px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; background: #f8fafc; }
    .weda .item-card:last-child { margin-bottom: 0; }
    .weda .item-top { display: flex; justify-content: space-between; gap: 12px; font-weight: 600; font-size: 14px; margin-bottom: 4px; }
    .weda .periode { font-size: 12px; color: #1d4ed8; white-space: nowrap; }
    .weda .footer { background: #f8fafc; padding: 16px 32px; font-size: 12px; color: #64748b; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
    .weda a { color: #1d4ed8; text-decoration: none; }
    .weda a:hover { text-decoration: underline; }
</style>

<div class="weda">
    <div class="weda-card">
        <div class="header">
            <div class="avatar">{{ $biodata['inisial'] }}</div>
            <div>
                <h1>{{ $biodata['nama_lengkap'] }}</h1>
                <p>
                    {{ $biodata['prodi'] }} ({{ $biodata['nim'] }}) • {{ $biodata['kampus'] }}
                </p>
                <p style="margin-top: 4px; font-size: 13px;">
                    GitHub: <strong>{{ $biodata['handle_github'] }}</strong> • {{ $biodata['domisili'] }}
                </p>
            </div>
        </div>

        <div class="section">
            <h2>Ringkasan Profil</h2>
            <p style="font-size: 14px;">{{ $biodata['ringkasan'] }}</p>
        </div>

        <div class="section">
            <h2>Informasi Akademik & Organisasi</h2>
            <div class="info-grid">
                <div class="info-item">
                    <label>Nama Panggilan</label>
                    <span>{{ $biodata['nama_panggilan'] }}</span>
                </div>
                <div class="info-item">
                    <label>NIM</label>
                    <span>{{ $biodata['nim'] }}</span>
                </div>
                <div class="info-item">
                    <label>Program Studi</label>
                    <span>{{ $biodata['prodi'] }}</span>
                </div>
                <div class="info-item">
                    <label>Organisasi</label>
                    <span>{{ $biodata['peran_organisasi'] }}</span>
                </div>
                <div class="info-item">
                    <label>Slug Profil (Str::slug)</label>
                    <span>{{ $biodata['slug_profil'] }}</span>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>Keahlian & Teknologi</h2>
            @if (!empty($biodata['keahlian']))
                <ul class="list">
                    @foreach ($biodata['keahlian'] as $skill)
                        <li>{{ $skill }}</li>
                    @endforeach
                </ul>
            @else
                <p style="font-size: 14px;">Belum ada data keahlian.</p>
            @endif
        </div>

        <div class="section">
            <h2>Pengalaman & Aktivitas</h2>
            @foreach ($biodata['pengalaman_dan_kegiatan'] as $item)
                <div class="item-card">
                    <div class="item-top">
                        <span>{{ $item['judul'] }}</span>
                        <span class="periode">{{ $item['periode'] }}</span>
                    </div>
                    <p style="font-size: 13px; color: #334155;">{{ $item['detail'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="section">
            <h2>Portofolio</h2>
            @forelse ($portofolio as $p)
                <div class="item-card">
                    <div class="item-top">
                        <span>{{ $p->judul }}</span>
                        <span class="periode">{{ $p->kategori }} • {{ $p->tahun }}</span>
                    </div>
                    <p style="font-size: 13px; color: #334155;">{{ $p->deskripsi }}</p>
                    @if ($p->teknologi)
                        <p style="font-size: 12px; color: #64748b; margin-top: 4px;">Teknologi: {{ $p->teknologi }}</p>
                    @endif
                    @if ($p->tautan)
                        <p style="font-size: 12px; margin-top: 4px;"><a href="{{ $p->tautan }}" target="_blank" rel="noopener">Lihat proyek</a></p>
                    @endif
                </div>
            @empty
                <p style="font-size: 14px;">Belum ada portofolio. Tambahkan lewat menu Kelola Portofolio.</p>
            @endforelse
            <p style="margin-top: 14px; font-size: 14px;">
                <a href="{{ route('portofolio.index') }}"><strong>Kelola Portofolio</strong></a>
            </p>
        </div>

        <div class="footer">
            <span>Diakses pada: {{ $biodata['waktu_akses'] }}</span>
            <span>
                <a href="{{ route('biodata.index') }}">Refresh Halaman</a> •
                Framework Laravel {{ app()->version() }}
            </span>
        </div>
    </div>
</div>
@endsection