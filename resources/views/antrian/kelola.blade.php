@extends('layouts.app')

@section('title', 'Kelola Antrian')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">Kelola antrian hari ini</h1>
    <a href="{{ route('beranda') }}" class="btn btn-outline-secondary btn-sm">Kembali ke dashboard</a>
</div>

@if (session('sukses'))
    <div class="alert alert-success py-2">{{ session('sukses') }}</div>
@endif
@if (session('galat'))
    <div class="alert alert-warning py-2">{{ session('galat') }}</div>
@endif

<div class="row g-3">
    @foreach (\App\Models\AntrianKlinik::LAYANAN as $kunci => $label)
        @php $daftar = $antrian->get($kunci, collect()); @endphp
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold mb-0">{{ $label }}</h2>
                        <form method="POST" action="{{ route('antrian.panggil', $kunci) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm fw-semibold">Panggil berikutnya</button>
                        </form>
                    </div>

                    @if ($daftar->isEmpty())
                        <p class="text-secondary small mb-0">Belum ada antrian hari ini.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr><th>Nomor</th><th>Pasien</th><th>Status</th><th></th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($daftar as $a)
                                        <tr>
                                            <td class="fw-semibold">{{ $a->nomor }}</td>
                                            <td>
                                                {{ $a->nama_pasien }}
                                                <div class="text-secondary small">{{ $a->kontak }}</div>
                                                @if ($a->keluhan)
                                                    <div class="text-secondary small">{{ \Illuminate\Support\Str::limit($a->keluhan, 70) }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($a->status === 'menunggu')
                                                    <span class="badge text-bg-secondary">Menunggu</span>
                                                @elseif ($a->status === 'dipanggil')
                                                    <span class="badge text-bg-success">Dipanggil</span>
                                                @else
                                                    <span class="badge text-bg-dark">Selesai</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if ($a->status === 'dipanggil')
                                                    <form method="POST" action="{{ route('antrian.selesai', $a) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-outline-dark btn-sm">Selesai</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection