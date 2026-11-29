@php $edit = $item->exists; @endphp
@extends('biodata.portofolio.layout')

@section('title', $edit ? 'Ubah Portofolio' : 'Tambah Portofolio')
@section('judul_halaman', $edit ? 'Ubah Portofolio' : 'Tambah Portofolio')

@section('konten')
    @if ($errors->any())
        <div class="alert alert-err">
            Data belum bisa disimpan:
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $edit ? route('portofolio.update', $item) : route('portofolio.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="field">
            <label for="judul">Judul proyek</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $item->judul) }}" maxlength="150" required>
        </div>

        <div class="row">
            <div class="field">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k }}" @selected(old('kategori', $item->kategori) === $k)>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="tahun">Tahun</label>
                <input type="number" id="tahun" name="tahun" value="{{ old('tahun', $item->tahun ?? date('Y')) }}" min="2000" max="2100" required>
            </div>
        </div>

        <div class="field">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $item->deskripsi) }}</textarea>
        </div>

        <div class="field">
            <label for="teknologi">Teknologi yang dipakai</label>
            <input type="text" id="teknologi" name="teknologi" value="{{ old('teknologi', $item->teknologi) }}" maxlength="200" placeholder="Contoh: Laravel, MySQL, Flutter">
        </div>

        <div class="field">
            <label for="tautan">Tautan proyek (opsional)</label>
            <input type="url" id="tautan" name="tautan" value="{{ old('tautan', $item->tautan) }}" placeholder="https://github.com/YanWeda/nama-repo">
        </div>

        <div style="display:flex; gap:8px;">
            <button class="btn" type="submit">{{ $edit ? 'Simpan perubahan' : 'Simpan portofolio' }}</button>
            <a class="btn btn-light" href="{{ route('portofolio.index') }}">Batal</a>
        </div>
    </form>
@endsection