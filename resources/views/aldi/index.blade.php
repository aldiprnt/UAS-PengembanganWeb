@extends('layouts.app')

@section('title', 'Portofolio — Kadek Aldi Pranata')

@section('content')
<style>
    .portfolio-hero {
        background: linear-gradient(135deg, #064e3b 0%, #047857 55%, #10b981 100%);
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
    .btn-jeep-light {
        background-color: #ffffff;
        color: #047857;
        border: none;
        transition: all 0.2s ease;
    }
    .btn-jeep-light:hover {
        background-color: #ecfdf5;
        color: #064e3b;
        transform: translateY(-1px);
    }
    .section-card {
        border: 1px solid #d1fae5;
        border-radius: 16px;
        background: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .section-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(6, 78, 59, 0.08);
    }
    .text-jeep {
        color: #047857 !important;
    }
    .bg-jeep-soft {
        background-color: #ecfdf5 !important;
        color: #047857 !important;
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
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
    }
    .project-item {
        border: 1px solid #d1fae5;
        border-radius: 12px;
        padding: 1.1rem;
        background: #f6fdf9;
        height: 100%;
    }
</style>

{{-- 1. HERO BANNER --}}
<div class="portfolio-hero shadow-sm mb-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4 position-relative" style="z-index: 1;">
        <div class="d-flex align-items-center gap-3 gap-md-4">
            <div class="avatar-circle">KA</div>
            <div>
                <span class="badge bg-white text-jeep fw-semibold mb-2 px-3 py-1 rounded-pill">
                    Mahasiswa S1 Informatika • UHN I Gusti Bagus Sugriwa Denpasar
                </span>
                <h2 class="fw-bold mb-1">Kadek Aldi Pranata</h2>
                <p class="mb-0" style="color: rgba(255, 255, 255, 0.8);">
                    Web Developer • PHP, Laravel, MySQL
                </p>
            </div>
        </div>
        <div>
            <a href="{{ route('aldi.create') }}" class="btn btn-jeep-light fw-semibold px-4 py-2 rounded-pill shadow-sm">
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
                        <div class="rounded-circle bg-jeep-soft fw-bold d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 1.15rem;">
                            {{ strtoupper(substr($item->nama_lengkap ?? $item->nama ?? 'KA', 0, 2)) }}
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">{{ $item->nama_lengkap ?? $item->nama ?? 'Kadek Aldi Pranata' }}</h5>
                            <small class="text-jeep fw-semibold">{{ $item->prodi ?? 'S1 Informatika' }}</small>
                        </div>
                    </div>
                    <span class="badge bg-jeep-soft rounded-pill px-3 py-1">
                        Data #{{ $loop->iteration }}
                    </span>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <div class="info-label">Tanggal Lahir</div>
                        <div class="info-value">{{ $item->tanggal_lahir ?? $item->tgl_lahir ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-label">Asal Daerah</div>
                        <div class="info-value">{{ $item->asal_daerah ?? $item->asal ?? $item->domisili ?? $item->alamat ?? 'Bali' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-label">Perguruan Tinggi</div>
                        <div class="info-value">{{ $item->perguruan_tinggi ?? $item->kampus ?? 'UHN I Gusti Bagus Sugriwa Denpasar' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-label">Program Studi</div>
                        <div class="info-value">{{ $item->prodi ?? 'S1 Informatika' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-label">Asal Sekolah</div>
                        <div class="info-value">{{ $item->asal_sekolah ?? $item->sekolah ?? 'SMAN 2 Bangli' }}</div>
                    </div>
                    @if(!empty($item->nim))
                    <div class="col-sm-6">
                        <div class="info-label">NIM</div>
                        <div class="info-value">{{ $item->nim }}</div>
                    </div>
                    @endif
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('aldi.edit', $item->id) }}" class="btn btn-outline-warning btn-sm px-3 rounded-pill fw-semibold">
                        Edit Profil
                    </a>
                    <form action="{{ route('aldi.destroy', $item->id) }}" method="POST" class="d-inline">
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
                <a href="{{ route('aldi.create') }}" class="btn btn-success rounded-pill px-4">+ Tambah Sekarang</a>
            </div>
        @endforelse
    </div>

    {{-- Kolom Kanan: Ringkasan & Keahlian --}}
    <div class="col-lg-5">
        <div class="section-card p-4 shadow-sm mb-4">
            <h6 class="fw-bold text-uppercase text-jeep mb-2" style="letter-spacing: 0.05em;">Tentang Saya</h6>
            <p class="text-secondary mb-0" style="font-size: 0.92rem; line-height: 1.65;">
                Mahasiswa S1 Informatika di UHN I Gusti Bagus Sugriwa Denpasar yang fokus pada pengembangan aplikasi web berbasis PHP, Laravel, dan MySQL, serta eksplorasi analisis data menggunakan Python.
            </p>
        </div>

        <div class="section-card p-4 shadow-sm">
            <h6 class="fw-bold text-uppercase text-jeep mb-3" style="letter-spacing: 0.05em;">Tech Stack & Tools</h6>
            <div class="d-flex flex-wrap gap-2">
                <span class="skill-badge">PHP</span>
                <span class="skill-badge">Laravel</span>
                <span class="skill-badge">MySQL</span>
                <span class="skill-badge">HTML & CSS</span>
                <span class="skill-badge">Bootstrap 5</span>
                <span class="skill-badge">Python</span>
                <span class="skill-badge">Git & GitHub</span>
            </div>
        </div>
    </div>
</div>

{{-- 3. SECTION PROJECT UNGGULAN --}}
<div class="section-card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold text-uppercase text-jeep mb-0" style="letter-spacing: 0.05em;">Project yang Pernah Dibuat</h6>
        <span class="badge bg-jeep-soft border border-success-subtle">3 Featured Projects</span>
    </div>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="project-item">
                <span class="badge bg-success mb-2">PHP & MySQL</span>
                <h6 class="fw-bold text-dark">AG Jeep Kintamani</h6>
                <p class="text-muted small mb-0">Website reservasi paket wisata jeep Kintamani berbasis PHP & MySQL dengan tampilan bertema alam hijau.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="project-item">
                <span class="badge" style="background-color: #047857;">PHP & MySQL</span>
                <h6 class="fw-bold text-dark mt-2">Sistem Reservasi Lapangan Futsal</h6>
                <p class="text-muted small mb-0">Aplikasi pemesanan jadwal lapangan berbasis web dengan pengecekan bentrok jadwal, dashboard admin, dan konfirmasi QR Code.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="project-item">
                <span class="badge" style="background-color: #065f46;">PHP Native MVC</span>
                <h6 class="fw-bold text-dark mt-2">Peminjaman Sarpras Kampus</h6>
                <p class="text-muted small mb-0">Sistem pengelolaan peminjaman fasilitas dan inventaris kampus berbasis arsitektur Model-View-Controller.</p>
            </div>
        </div>
    </div>
</div>
@endsection