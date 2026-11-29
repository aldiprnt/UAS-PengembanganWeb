<?php

namespace App\Http\Controllers;

use App\Models\BiodataDwi;
use Illuminate\Http\Request;

class DwiController extends Controller
{
    public function index()
    {
        $biodata = BiodataDwi::all();
        return view('dwi.index', compact('biodata'));
    }

    public function create()
    {
        return view('dwi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'kampus' => 'required',
            'domisili' => 'required',
        ]);

        BiodataDwi::create($request->all());
        return redirect()->route('dwi.index')->with('success', 'Data biodata Dwi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = BiodataDwi::findOrFail($id);
        return view('dwi.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'kampus' => 'required',
            'domisili' => 'required',
        ]);

        $item = BiodataDwi::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('dwi.index')->with('success', 'Data biodata Dwi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = BiodataDwi::findOrFail($id);
        $item->delete();
        return redirect()->route('dwi.index')->with('success', 'Data biodata Dwi berhasil dihapus!');
    }
}