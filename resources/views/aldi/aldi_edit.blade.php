@extends('layouts.app')

@section('title', 'Edit Biodata Aldi')

@section('content')
<div class="card shadow-sm col-md-7 mx-auto">
    <div class="card-header bg-white"><h5 class="mb-0">Edit Data Biodata</h5></div>
    <div class="card-body">
        <form action="{{ route('aldi.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="{{ $item->nama }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="text" name="tanggal_lahir" class="form-control" value="{{ $item->tanggal_lahir }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Asal Daerah</label>
                <input type="text" name="asal" class="form-control" value="{{ $item->asal }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Perguruan Tinggi</label>
                <input type="text" name="kampus" class="form-control" value="{{ $item->kampus }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Program Studi</label>
                <input type="text" name="prodi" class="form-control" value="{{ $item->prodi }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Asal Sekolah</label>
                <input type="text" name="asal_sekolah" class="form-control" value="{{ $item->asal_sekolah }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('aldi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection