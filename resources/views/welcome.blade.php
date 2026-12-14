@extends('layouts.app')

@section('title', 'Klinik Sehat | Dashboard')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&display=swap" rel="stylesheet">

<style>
    .klinik { color: #0f2e2b; }
    .klinik .judul-font { font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-weight: 800; letter-spacing: -0.02em; }
    .klinik .hero { background: #0b4f4a; color: #fff; border-radius: 18px; padding: 48px; margin-bottom: 28px; }
    .klinik .hero .label { font-size: .85rem; color: #a7e3da; font-weight: 600; margin-bottom: 10px; }
    .klinik .hero h1 { font-size: clamp(2rem, 5.5vw, 3.4rem); line-height: 1.05; margin: 0 0 14px; max-width: 18ch; }
    .klinik .hero p { color: #cfeee9; max-width: 50ch; margin: 0 0 24px; line-height: 1.7; }
    .klinik .btn-utama { background: #ffd166; color: #3a2a00; font-weight: 700; border: 0; }
    .klinik .btn-utama:hover { background: #ffc43d; color: #3a2a00; }
    .klinik .btn-garis { border: 1px solid #a7e3da; color: #fff; font-weight: 600; }
    .klinik .btn-garis:hover { background: rgba(255,255,255,.12); color: #fff; }
    .klinik .tanggal { font-size: .85rem; color: #5b7571; margin-bottom: 14px; }
    .klinik .panel { background: #fff; border: 1px solid #d5e5e2; border-radius: 14px; padding: 24px; height: 100%; display: flex; flex-direction: column; gap: 16px; }
    .klinik .panel h3 { font-size: 1.15rem; margin: 0; }
    .klinik .dipanggil-label { font-size: .8rem; color: #5b7571; font-weight: 600; }
    .klinik .nomor { font-size: 3.2rem; line-height: 1; color: #0b4f4a; }
    .klinik .nomor.kosong { color: #b7c9c6; }
    .klinik .nama-dipanggil { font-size: .9rem; color: #5b7571; min-height: 1.4em; }
    .klinik .chips { display: flex; gap: 10px; flex-wrap: wrap; }
    .klinik .chip { background: #e6f4f1; border-radius: 999px; padding: 4px 14px; font-size: .85rem; font-weight: 600; }
    .klinik .btn-ambil { background: #0b4f4a; color: #fff; font-weight: 700; margin-top: auto; }
    .klinik .btn-ambil:hover { background: #083e3a; color: #fff; }
    .klinik .langkah { background: #fff; border: 1px solid #d5e5e2; border-radius: 14px; padding: 20px 24px; height: 100%; }
    .klinik .langkah .no { width: 32px; height: 32px; border-radius: 50%; background: #e6f4f1; color: #0b4f4a; font-weight: 800; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 10px; }
    .klinik .langkah p { margin: 4px 0 0; font-size: .9rem; color: #5b7571; }
    .klinik .kaki { font-size: .8rem; color: #5b7571; margin-top: 28px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
    .klinik .kaki a { color: #0b4f4a; }
    @media (max-width: 575px) { .klinik .hero { padding: 32px 22px; } }
</style>

<div class="klinik">
    <section class="hero">
        <div class="label">Klinik Sehat</div>
        <h1 class="judul-font">Berobat tanpa antre panjang.</h1>
        <p>Ambil nomor antrian dari mana saja, lalu pantau giliran Anda langsung dari halaman ini. Pilih konsultasi online atau kunjungi store kami.</p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('antrian.ambil', 'konsultasi') }}" class="btn btn-utama">Konsultasi Online</a>
            <a href="{{ route('antrian.ambil', 'store') }}" class="btn btn-garis">Ke Store</a>
        </div>
    </section>

    @if (session('galat'))
        <div class="alert alert-danger">{{ session('galat') }}</div>
    @endif

    <div class="tanggal">Antrian hari ini, {{ now()->translatedFormat('l, d F Y') }}</div>
    <div class="row g-3">
        @foreach ($ringkasan as $kunci => $r)
            <div class="col-12 col-md-6">
                <div class="panel">
                    <h3 class="judul-font">{{ $r['label'] }}</h3>
                    <div>
                        <div class="dipanggil-label">Sedang dipanggil</div>
                        <div class="nomor judul-font {{ $r['dipanggil'] ? '' : 'kosong' }}">{{ $r['dipanggil']->nomor ?? '—' }}</div>
                        <div class="nama-dipanggil">{{ $r['dipanggil']->nama_pasien ?? 'Belum ada yang dipanggil' }}</div>
                    </div>
                    <div class="chips">
                        <span class="chip">Menunggu: {{ $r['menunggu'] }}</span>
                        <span class="chip">Selesai: {{ $r['selesai'] }}</span>
                    </div>
                    <a href="{{ route('antrian.ambil', $kunci) }}" class="btn btn-ambil">Ambil antrian {{ $r['label'] }}</a>
                </div>
            </div>
        @endforeach
    </div>

    <h2 class="judul-font fs-4 mt-4 mb-3">Cara mengambil antrian</h2>
    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="langkah">
                <div class="no">1</div>
                <strong>Pilih layanan</strong>
                <p>Konsultasi online untuk bertanya pada tenaga kesehatan, atau Store untuk keperluan pembelian.</p>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="langkah">
                <div class="no">2</div>
                <strong>Isi data singkat</strong>
                <p>Nama, nomor WhatsApp, dan keluhan. Nomor antrian langsung muncul.</p>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="langkah">
                <div class="no">3</div>
                <strong>Pantau giliran</strong>
                <p>Halaman tiket menampilkan berapa antrian di depan Anda dan diperbarui otomatis.</p>
            </div>
        </div>
    </div>

    <div class="kaki">
        <span>Dikembangkan oleh Kelompok H2 (hiiiihuuuu)</span>
        <a href="{{ route('antrian.kelola') }}">Halaman petugas: kelola antrian</a>
    </div>
</div>
@endsection