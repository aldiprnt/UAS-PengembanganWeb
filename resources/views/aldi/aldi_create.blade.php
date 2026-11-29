@extends('layouts.app')

@section('title', 'Tambah Biodata Aldi')

@section('content')
<div class="card shadow-sm col-md-7 mx-auto">
    <div class="card-header bg-white"><h5 class="mb-0">Tambah Data Biodata</h5></div>
    <div class="card-body">
        <form action="{{ route('aldi.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="Kadek Aldi Pranata" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="text" name="tanggal_lahir" class="form-control" value="3 Juni 2006" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Asal Daerah</label>
                <input type="text" name="asal" class="form-control" value="Bali" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Perguruan Tinggi</label>
                <input type="text" name="kampus" class="form-control" value="UHN I Gusti Bagus Sugriwa Denpasar" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Program Studi</label>
                <input type="text" name="prodi" class="form-control" value="S1 Informatika" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Asal Sekolah</label>
                <input type="text" name="asal_sekolah" class="form-control" value="SMAN 2 Bangli" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="{{ route('aldi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection