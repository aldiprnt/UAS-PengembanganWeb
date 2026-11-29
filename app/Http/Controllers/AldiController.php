<?php

namespace App\Http\Controllers;

use App\Models\BiodataAldi;
use Illuminate\Http\Request;

class AldiController extends Controller
{
    // READ: Menampilkan daftar biodata dari database
    public function index()
    {
        $biodata = BiodataAldi::all();
        return view('aldi.index', compact('biodata'));
    }

    // CREATE (Form): Menampilkan form tambah biodata
    public function create()
    {
        return view('aldi.aldi_create');
    }

    // CREATE (Proses): Menyimpan data baru ke MySQL
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'tanggal_lahir' => 'required',
            'asal' => 'required',
            'kampus' => 'required',
            'prodi' => 'required',
            'asal_sekolah' => 'required',
        ]);

        BiodataAldi::create($request->all());
        return redirect()->route('aldi.index')->with('success', 'Data biodata berhasil ditambahkan!');
    }

    // UPDATE (Form): Menampilkan form edit biodata
    public function edit($id)
    {
        $item = BiodataAldi::findOrFail($id);
        return view('aldi.aldi_edit', compact('item'));
    }

    // UPDATE (Proses): Memperbarui data di MySQL
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'tanggal_lahir' => 'required',
            'asal' => 'required',
            'kampus' => 'required',
            'prodi' => 'required',
            'asal_sekolah' => 'required',
        ]);

        $item = BiodataAldi::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('aldi.index')->with('success', 'Data biodata berhasil diperbarui!');
    }

    // DELETE: Menghapus data dari MySQL
    public function destroy($id)
    {
        $item = BiodataAldi::findOrFail($id);
        $item->delete();
        return redirect()->route('aldi.index')->with('success', 'Data biodata berhasil dihapus!');
    }
}