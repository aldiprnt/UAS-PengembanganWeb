@extends('layouts.app')

@section('title', 'Tiket Antrian ' . $antrian->nomor)

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        @if (session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif

        <div class="card shadow-sm border-0 text-center">
            <div class="card-body p-4">
                <div class="text-secondary small">{{ $antrian->label_layanan }} • {{ $antrian->tanggal->translatedFormat('d F Y') }}</div>
                <div class="display-3 fw-bold text-primary my-2">{{ $antrian->nomor }}</div>
                <div class="fw-semibold">{{ $antrian->nama_pasien }}</div>

                <div class="my-3">
                    @if ($antrian->status === 'menunggu')
                        <span class="badge text-bg-secondary fs-6">Menunggu</span>
                    @elseif ($antrian->status === 'dipanggil')
                        <span class="badge text-bg-success fs-6">Giliran Anda, silakan masuk</span>
                    @else
                        <span class="badge text-bg-dark fs-6">Selesai</span>
                    @endif
                </div>

                @if ($antrian->status === 'menunggu' && $antrian->tanggal->isToday())
                    <p class="mb-1">Antrian di depan Anda: <strong>{{ $didepan }}</strong></p>
                    <p class="text-secondary small mb-0">Sedang dipanggil: {{ $sedangDipanggil->nomor ?? 'belum ada' }}</p>
                @endif

                @if ($antrian->status === 'menunggu' && ! $antrian->tanggal->isToday())
                    <p class="text-secondary small mb-0">Tiket ini dari hari sebelumnya. Silakan ambil antrian baru.</p>
                @endif
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-center mt-3">
            <a href="{{ route('beranda') }}" class="btn btn-outline-secondary btn-sm">Kembali ke dashboard</a>
            <a href="{{ route('antrian.tiket', $antrian) }}" class="btn btn-outline-primary btn-sm">Perbarui</a>
        </div>
    </div>
</div>

@if ($antrian->status !== 'selesai' && $antrian->tanggal->isToday())
    <script>setTimeout(function () { location.reload(); }, 15000);</script>
@endif
@endsection