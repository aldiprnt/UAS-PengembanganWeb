@extends('layouts.app')

@section('title', 'Portofolio — Ni Kadek Dwi Puspitasari')

@section('content')
<style>
    .portfolio-hero {
        background: linear-gradient(135deg, #4c1d95 0%, #6d28d9 55%, #8b5cf6 100%);
        border-radius: 18px;
        color: #ffffff;
        padding: 2.5rem;
        position: relative;
        overflow: hidden;
    }
    .portfolio-hero::after {
        content: "";
        position: absolute;
        top: -50px;
        right: -50px;
        width: 240px;
        height: 240px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
    }
    .avatar-circle {
        width: 86px;
        height: 86px;
        background: rgba(255, 255, 255, 0.16);
        border: 2px solid rgba(255, 255, 255, 0.45);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    .btn-dwi-light {
        background-color: #ffffff;
        color: #6d28d9;
        border: none;
        transition: all 0.2s ease;
    }
    .btn-dwi-light:hover {
        background-color: #f5f3ff;
        color: #4c1d95;
        transform: translateY(-1px);
    }
    .section-card {
        border: 1px solid #ede9fe;
        border-radius: 16px;
        background: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .section-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(109, 40, 217, 0.08);
    }
    .text-dwi {
        color: #6d28d9 !important;
    }
    .bg-dwi-soft {
        background-color: #f5f3ff !important;
        color: #6d28d9 !important;
    }
    .info-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 2px;
    }
    .info-value {
        font-size: 0.95rem;
        color: #0f172a;
        font-weight: 600;
    }
    .skill-badge {
        background: #f5f3ff;
        color: #5b21b6;
        border: 1px solid #ddd6fe;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
    }
    .project-item {
        border: 1px solid #ede9fe;
        border-radius: 12px;
        padding: 1.1rem;
        background: #faf8ff;
        height: 100%;
    }
</style>

{{-- 1. HERO BANNER --}}
<div class="portfolio-hero shadow-sm mb-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4 position-relative" style="z-index: 1;">
        <div class="d-flex align-items-center gap-3 gap-md-4">
            <div class="avatar-circle">DP</div>
            <div>
                <span class="badge bg-white text-dwi fw-semibold mb-2 px-3 py-1 rounded-pill">
                    Mahasiswa Informatika • UHN I Gusti Bagus Sugriwa Denpasar
                </span>
                <h2 class="fw-bold mb-1">Ni Kadek Dwi Puspitasari</h2>
                <p class="mb-0" style="color: rgba(255, 255, 255, 0.82);">
                    Web Development • Data Visualization & Software Quality Assurance
                </p>
            </div>
        </div>
        <div class="flex-shrink-0">
            <a href="{{ route('dwi.create') }}" class="btn btn-dwi-light fw-semibold px-4 py-2 rounded-3 shadow-sm text-nowrap">
                + Tambah Data Biodata
            </a>
        </div>
    </div>
</div>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- 2. GRID UTAMA: BIODATA DATABASE (KIRI) & TENTANG + SKILL (KANAN) --}}
<div class="row g-4 mb-4">
    {{-- Kolom Kiri: Data Dinamis dari MySQL (CRUD) --}}
    <div class="col-lg-7">
        @forelse($biodata as $item)
            <div class="section-card p-4 shadow-sm mb-3">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-dwi-soft fw-bold d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 1.15rem;">
                            {{ strtoupper(substr($item->nama_lengkap ?? $item->nama ?? 'DP', 0, 2)) }}
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">{{ $item->nama_lengkap ?? $item->nama }}</h5>
                            <small class="text-dwi fw-semibold">{{ $item->nim }}</small>
                        </div>
                    </div>
                    <span class="badge bg-dwi-soft rounded-pill px-3 py-1">
                        Data #{{ $loop->iteration }}
                    </span>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <div class="info-label">Program Studi</div>
                        <div class="info-value">{{ $item->prodi ?? $item->program_studi ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-label">Kampus</div>
                        <div class="info-value">{{ $item->kampus ?? '-' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="info-label">Domisili</div>
                        <div class="info-value">{{ $item->domisili ?? $item->alamat ?? '-' }}</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('dwi.edit', $item->id) }}" class="btn btn-outline-warning btn-sm px-3 rounded-pill fw-semibold">
                        Edit Profil
                    </a>
                    <form action="{{ route('dwi.destroy', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill fw-semibold" onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="section-card p-5 text-center shadow-sm">
                <h5 class="fw-bold text-dark mb-2">Belum Ada Data Biodata</h5>
                <p class="text-muted mb-3">Klik tombol <strong>+ Tambah Data Biodata</strong> untuk mengisi data ke database.</p>
                <a href="{{ route('dwi.create') }}" class="btn text-white rounded-pill px-4" style="background-color: #6d28d9;">+ Tambah Sekarang</a>
            </div>
        @endforelse
    </div>

    {{-- Kolom Kanan: Ringkasan & Keahlian --}}
    <div class="col-lg-5">
        <div class="section-card p-4 shadow-sm mb-4">
            <h6 class="fw-bold text-uppercase text-dwi mb-2" style="letter-spacing: 0.05em;">Tentang Saya</h6>
            <p class="text-secondary mb-0" style="font-size: 0.92rem; line-height: 1.65;">
                Mahasiswa Informatika di Universitas Hindu Negeri I Gusti Bagus Sugriwa Denpasar yang tertarik pada pengembangan aplikasi web, visualisasi data, pembelajaran mesin, serta penjaminan kualitas perangkat lunak.
            </p>
        </div>

        <div class="section-card p-4 shadow-sm">
            <h6 class="fw-bold text-uppercase text-dwi mb-3" style="letter-spacing: 0.05em;">Keahlian & Minat</h6>
            <div class="d-flex flex-wrap gap-2">
                <span class="skill-badge">HTML & CSS</span>
                <span class="skill-badge">PHP & Laravel</span>
                <span class="skill-badge">BLACKBOX TESTING</span>
            </div>
        </div>
    </div>
</div>

{{-- 3. SECTION PROJECT / KARYA --}}
<div class="section-card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold text-uppercase text-dwi mb-0" style="letter-spacing: 0.05em;">Project & Pengalaman</h6>
        <span class="badge bg-dwi-soft border">Portofolio Akademik</span>
    </div>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="project-item">
                <span class="badge mb-2" style="background-color: #6d28d9;">Laravel & MySQL</span>
                <h6 class="fw-bold text-dark">Sistem Biodata Kelompok UAS</h6>
                <p class="text-muted small mb-0">Pengembangan modul CRUD biodata terintegrasi menggunakan framework Laravel dan database MySQL.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="project-item">
                <span class="badge" style="background-color: #5b21b6;">Data Visualization</span>
                <h6 class="fw-bold text-dark mt-2">Dashboard Analisis & Visualisasi Data</h6>
                <p class="text-muted small mb-0">Pengolahan serta penyajian grafik interaktif untuk mendukung analisis informasi berbasis data.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="project-item">
                <span class="badge" style="background-color: #4c1d95;">Software QA</span>
                <h6 class="fw-bold text-dark mt-2">Pengujian Kualitas Perangkat Lunak</h6>
                <p class="text-muted small mb-0">Perancangan skenario uji fungsional dan evaluasi antarmuka pengguna pada aplikasi berbasis web.</p>
            </div>
        </div>
    </div>
</div>
@endsection