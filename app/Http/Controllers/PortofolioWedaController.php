<?php

namespace App\Http\Controllers;

use App\Models\PortofolioWeda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortofolioWedaController extends Controller
{
    public const KATEGORI = ['Web', 'Mobile', 'Data', 'Desain', 'Lainnya'];

    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $items = PortofolioWeda::query()
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($w) use ($cari) {
                    $w->where('judul', 'like', "%{$cari}%")
                      ->orWhere('kategori', 'like', "%{$cari}%")
                      ->orWhere('teknologi', 'like', "%{$cari}%");
                });
            })
            ->latest('id')          // data terbaru di atas
            ->paginate(10)          // maksimal 10 data per halaman
            ->withQueryString();

        return view('biodata.portofolio.index', compact('items', 'cari'));
    }

    public function create(): View
    {
        return view('biodata.portofolio.form', [
            'item' => new PortofolioWeda(),
            'kategori' => self::KATEGORI,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        PortofolioWeda::create($this->validated($request));

        return redirect()->route('portofolio.index')
            ->with('sukses', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(PortofolioWeda $portofolio): View
    {
        return view('biodata.portofolio.form', [
            'item' => $portofolio,
            'kategori' => self::KATEGORI,
        ]);
    }

    public function update(Request $request, PortofolioWeda $portofolio): RedirectResponse
    {
        $portofolio->update($this->validated($request));

        return redirect()->route('portofolio.index')
            ->with('sukses', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(PortofolioWeda $portofolio): RedirectResponse
    {
        $portofolio->delete();

        return redirect()->route('portofolio.index')
            ->with('sukses', 'Portofolio berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'judul'     => ['required', 'string', 'max:150'],
            'kategori'  => ['required', 'in:' . implode(',', self::KATEGORI)],
            'deskripsi' => ['required', 'string'],
            'teknologi' => ['nullable', 'string', 'max:200'],
            'tautan'    => ['nullable', 'url', 'max:255'],
            'tahun'     => ['required', 'integer', 'between:2000,2100'],
        ], [
            'judul.required'     => 'Judul proyek wajib diisi.',
            'kategori.required'  => 'Pilih kategori proyek.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'tautan.url'         => 'Tautan harus berupa URL lengkap, contoh: https://github.com/YanWeda/proyek.',
            'tahun.required'     => 'Tahun wajib diisi.',
            'tahun.between'      => 'Tahun harus antara 2000 dan 2100.',
        ]);
    }
}