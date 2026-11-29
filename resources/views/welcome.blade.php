@extends('layouts.app')

@section('title', 'Kelompok H2 | UAS Pengembangan Web')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&display=swap" rel="stylesheet">

<style>
    .h2-home { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; color: #10213a; }
    .h2-home .hero { background: #10213a; color: #fff; border-radius: 18px; padding: 56px 48px; margin-bottom: 32px; overflow: hidden; }
    .h2-home .hero-title { font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-weight: 800; font-size: clamp(3.2rem, 10vw, 6.5rem); line-height: .95; letter-spacing: -0.03em; margin: 0 0 20px; }
    .h2-home .hero-title .sub { color: #ffd166; font-size: .55em; vertical-align: baseline; position: relative; top: .28em; margin-left: .04em; }
    .h2-home .arti { font-size: 1.15rem; margin: 0 0 6px; color: #cbd5e1; }
    .h2-home .arti strong { color: #ffd166; font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-weight: 800; font-size: 1.5rem; letter-spacing: .01em; display: inline-block; animation: h2-sway 3.2s ease-in-out infinite; transform-origin: left center; }
    .h2-home .hero p.lead-text { max-width: 52ch; color: #cbd5e1; margin: 18px 0 0; line-height: 1.7; }
    @keyframes h2-sway { 0%, 100% { transform: rotate(-1.5deg) translateY(0); } 50% { transform: rotate(1.5deg) translateY(-3px); } }
    @media (prefers-reduced-motion: reduce) { .h2-home .arti strong { animation: none; } }

    .h2-home h2.judul { font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-weight: 800; font-size: 1.5rem; margin: 0 0 16px; }
    .h2-home .anggota { background: #fff; border: 1px solid #dbe3ee; border-radius: 12px; padding: 20px; height: 100%; display: flex; flex-direction: column; gap: 14px; }
    .h2-home .inisial { width: 52px; height: 52px; border-radius: 12px; background: #e8efff; color: #0d3fa6; font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-weight: 800; font-size: 1.4rem; display: flex; align-items: center; justify-content: center; }
    .h2-home .anggota h3 { font-size: 1.05rem; font-weight: 700; margin: 0; }
    .h2-home .anggota p { font-size: .85rem; color: #5b6b82; margin: 2px 0 0; }
    .h2-home .anggota .btn { margin-top: auto; }

    .h2-home .info { background: #fff; border: 1px solid #dbe3ee; border-radius: 12px; padding: 20px 24px; margin-top: 32px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px 24px; }
    .h2-home .info dt { font-size: .78rem; color: #5b6b82; font-weight: 600; }
    .h2-home .info dd { margin: 0; font-size: .95rem; font-weight: 600; }
    @media (max-width: 575px) { .h2-home .hero { padding: 36px 24px; } }
</style>

<div class="h2-home">
    <section class="hero">
        <h1 class="hero-title">Kelompok H<span class="sub">2</span></h1>
        <p class="arti">H2 artinya <strong>hiiiihuuuu</strong></p>
        <p class="lead-text">Selamat datang di proyek UAS Pengembangan Web kami. Pilih salah satu anggota di bawah, atau lewat menu di atas, untuk melihat biodata masing-masing.</p>
    </section>

    <h2 class="judul">Anggota kelompok</h2>
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="anggota">
                <div class="inisial">W</div>
                <div>
                    <h3>Weda</h3>
                    <p>I Wayan Weda Adi Putra</p>
                </div>
                <a href="{{ url('/biodata') }}" class="btn btn-primary btn-sm">Lihat biodata</a>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="anggota">
                <div class="inisial">A</div>
                <div>
                    <h3>Aldi</h3>
                    <p>Anggota Kelompok H2</p>
                </div>
                <a href="{{ url('/aldi') }}" class="btn btn-primary btn-sm">Lihat biodata</a>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="anggota">
                <div class="inisial">D</div>
                <div>
                    <h3>Dwi</h3>
                    <p>Anggota Kelompok H2</p>
                </div>
                <a href="{{ url('/dwi') }}" class="btn btn-primary btn-sm">Lihat biodata</a>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="anggota">
                <div class="inisial">I</div>
                <div>
                    <h3>Indrayana</h3>
                    <p>Anggota Kelompok H2</p>
                </div>
                <button type="button" class="btn btn-outline-secondary btn-sm" disabled>Halaman segera hadir</button>
            </div>
        </div>
    </div>

    <dl class="info">
        <div>
            <dt>Mata kuliah</dt>
            <dd>UAS Pengembangan Web</dd>
        </div>
        <div>
            <dt>Framework</dt>
            <dd>Laravel {{ app()->version() }}, konsep MVC</dd>
        </div>
        <div>
            <dt>Database</dt>
            <dd>uas_pengembangan_web</dd>
        </div>
    </dl>
</div>
@endsection