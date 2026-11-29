@extends('layouts.app')

@section('title', 'Edit Biodata Dwi')

@section('content')
<div class="card shadow-sm col-md-7 mx-auto">
    <div class="card-header bg-white"><h5 class="mb-0">Edit Data Biodata Dwi</h5></div>
    <div class="card-body">
        <form action="{{ route('dwi.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" value="{{ $item->nama_lengkap }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control" value="{{ $item->nim }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Program Studi</label>
                <input type="text" name="prodi" class="form-control" value="{{ $item->prodi }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kampus</label>
                <input type="text" name="kampus" class="form-control" value="{{ $item->kampus }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Domisili</label>
                <input type="text" name="domisili" class="form-control" value="{{ $item->domisili }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('dwi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection