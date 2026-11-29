@extends('biodata.portofolio.layout')

@section('title', 'Kelola Portofolio')
@section('judul_halaman', 'Kelola Portofolio')

@section('konten')
    <div class="toolbar">
        <form method="GET" action="{{ route('portofolio.index') }}">
            <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari judul, kategori, teknologi">
            <button class="btn btn-light" type="submit">Cari</button>
        </form>
        <a class="btn" href="{{ route('portofolio.create') }}">Tambah portofolio</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Proyek</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $items->firstItem() + $loop->index }}</td>
                        <td>
                            <strong>{{ $item->judul }}</strong>
                            <div class="muted">{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</div>
                            @if ($item->teknologi)
                                <div class="muted">Teknologi: {{ $item->teknologi }}</div>
                            @endif
                            @if ($item->tautan)
                                <div class="muted"><a href="{{ $item->tautan }}" target="_blank" rel="noopener">Lihat proyek</a></div>
                            @endif
                        </td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->tahun }}</td>
                        <td>
                            <div class="aksi">
                                <a class="btn btn-light btn-sm" href="{{ route('portofolio.edit', $item) }}">Ubah</a>
                                <form method="POST" action="{{ route('portofolio.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus portofolio &quot;{{ addslashes($item->judul) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            @if ($cari !== '')
                                Tidak ada portofolio yang cocok dengan "{{ $cari }}".
                            @else
                                Belum ada portofolio. Klik "Tambah portofolio" untuk mulai.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($items->hasPages())
        <div class="pager">
            <span>Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }} ({{ $items->total() }} data)</span>
            <span style="display:flex; gap:8px;">
                @if ($items->onFirstPage())
                    <span class="btn btn-light btn-sm" style="opacity:.5">Sebelumnya</span>
                @else
                    <a class="btn btn-light btn-sm" href="{{ $items->previousPageUrl() }}">Sebelumnya</a>
                @endif
                @if ($items->hasMorePages())
                    <a class="btn btn-light btn-sm" href="{{ $items->nextPageUrl() }}">Berikutnya</a>
                @else
                    <span class="btn btn-light btn-sm" style="opacity:.5">Berikutnya</span>
                @endif
            </span>
        </div>
    @endif
@endsection