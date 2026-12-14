@extends('layouts.app')

@section('title', 'Ambil Antrian ' . $label)

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h4 fw-bold mb-1">Ambil antrian {{ $label }}</h1>
                <p class="text-secondary small mb-4">Isi data berikut. Nomor antrian dibuat otomatis setelah Anda menyimpan.</p>

                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('antrian.simpan') }}">
                    @csrf
                    <input type="hidden" name="layanan" value="{{ $layanan }}">

                    <div class="mb-3">
                        <label for="nama_pasien" class="form-label fw-semibold">Nama pasien</label>
                        <input type="text" id="nama_pasien" name="nama_pasien" value="{{ old('nama_pasien') }}" maxlength="100" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="kontak" class="form-label fw-semibold">Nomor WhatsApp / telepon</label>
                        <input type="text" id="kontak" name="kontak" value="{{ old('kontak') }}" maxlength="20" placeholder="08xxxxxxxxxx" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label for="keluhan" class="form-label fw-semibold">
                            {{ $layanan === 'konsultasi' ? 'Keluhan' : 'Keperluan (opsional)' }}
                        </label>
                        <textarea id="keluhan" name="keluhan" rows="4" maxlength="1000" class="form-control"
                                  @if ($layanan === 'konsultasi') required @endif>{{ old('keluhan') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold">Ambil nomor antrian</button>
                        <a href="{{ route('beranda') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection