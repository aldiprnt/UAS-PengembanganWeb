<?php

namespace App\Http\Controllers;

use App\Models\AntrianKlinik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AntrianKlinikController extends Controller
{
    /** Dashboard halaman awal: ringkasan antrian hari ini. */
    public function dashboard(): View
    {
        $semua = AntrianKlinik::hariIni()->get()->groupBy('layanan');

        $ringkasan = [];
        foreach (AntrianKlinik::LAYANAN as $kunci => $label) {
            $data = $semua->get($kunci, collect());

            $ringkasan[$kunci] = [
                'label'     => $label,
                'dipanggil' => $data->where('status', 'dipanggil')->sortByDesc('urutan')->first(),
                'menunggu'  => $data->where('status', 'menunggu')->count(),
                'selesai'   => $data->where('status', 'selesai')->count(),
            ];
        }

        return view('welcome', compact('ringkasan'));
    }

    /** Form ambil antrian. */
    public function ambil(string $layanan): View
    {
        return view('antrian.ambil', [
            'layanan' => $layanan,
            'label'   => AntrianKlinik::LAYANAN[$layanan],
        ]);
    }

    /** Simpan antrian dan buat nomor urut otomatis. */
    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'layanan'     => ['required', 'in:' . implode(',', array_keys(AntrianKlinik::LAYANAN))],
            'nama_pasien' => ['required', 'string', 'max:100'],
            'kontak'      => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'keluhan'     => ['required_if:layanan,konsultasi', 'nullable', 'string', 'max:1000'],
        ], [
            'nama_pasien.required' => 'Nama pasien wajib diisi.',
            'kontak.required'      => 'Nomor WhatsApp/telepon wajib diisi.',
            'kontak.regex'         => 'Nomor hanya boleh angka, spasi, tanda + atau -, panjang 8 sampai 20 karakter.',
            'keluhan.required_if'  => 'Keluhan wajib diisi untuk konsultasi online.',
        ]);

        $antrian = DB::transaction(function () use ($data) {
            $urutan = (int) AntrianKlinik::hariIni()
                ->where('layanan', $data['layanan'])
                ->lockForUpdate()
                ->max('urutan') + 1;

            return AntrianKlinik::create([
                'nama_pasien' => $data['nama_pasien'],
                'kontak'      => $data['kontak'],
                'layanan'     => $data['layanan'],
                'keluhan'     => $data['keluhan'] ?? null,
                'urutan'      => $urutan,
                'tanggal'     => today()->toDateString(),
                'status'      => 'menunggu',
            ]);
        });

        return redirect()->route('antrian.tiket', $antrian)
            ->with('sukses', 'Antrian berhasil dibuat. Simpan nomor Anda.');
    }

    /** Tiket antrian pasien (halaman pantau giliran). */
    public function tiket(AntrianKlinik $antrian): View
    {
        $didepan = 0;
        $sedangDipanggil = null;

        if ($antrian->tanggal->isToday()) {
            $didepan = AntrianKlinik::hariIni()
                ->where('layanan', $antrian->layanan)
                ->where('status', 'menunggu')
                ->where('urutan', '<', $antrian->urutan)
                ->count();

            $sedangDipanggil = AntrianKlinik::hariIni()
                ->where('layanan', $antrian->layanan)
                ->where('status', 'dipanggil')
                ->orderByDesc('urutan')
                ->first();
        }

        return view('antrian.tiket', compact('antrian', 'didepan', 'sedangDipanggil'));
    }

    /** Halaman petugas: kelola antrian hari ini. */
    public function kelola(): View
    {
        $antrian = AntrianKlinik::hariIni()
            ->orderBy('urutan')
            ->get()
            ->groupBy('layanan');

        return view('antrian.kelola', compact('antrian'));
    }

    /** Panggil nomor berikutnya (nomor yang sedang dipanggil otomatis selesai). */
    public function panggil(string $layanan): RedirectResponse
    {
        $label = AntrianKlinik::LAYANAN[$layanan];

        $berikutnya = DB::transaction(function () use ($layanan) {
            AntrianKlinik::hariIni()
                ->where('layanan', $layanan)
                ->where('status', 'dipanggil')
                ->update(['status' => 'selesai']);

            $next = AntrianKlinik::hariIni()
                ->where('layanan', $layanan)
                ->where('status', 'menunggu')
                ->orderBy('urutan')
                ->lockForUpdate()
                ->first();

            $next?->update(['status' => 'dipanggil']);

            return $next;
        });

        if (! $berikutnya) {
            return back()->with('galat', "Tidak ada pasien yang menunggu di layanan {$label}.");
        }

        return back()->with('sukses', "Memanggil {$berikutnya->nomor} ({$berikutnya->nama_pasien}) untuk {$label}.");
    }

    /** Tandai selesai tanpa memanggil berikutnya. */
    public function selesai(AntrianKlinik $antrian): RedirectResponse
    {
        if ($antrian->status === 'dipanggil') {
            $antrian->update(['status' => 'selesai']);
        }

        return back()->with('sukses', "Antrian {$antrian->nomor} ditandai selesai.");
    }
}