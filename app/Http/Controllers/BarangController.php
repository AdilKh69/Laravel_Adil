<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        return view('barang.index', compact('barang'));
    }

    public function store(Request $request)
{
    // Validasi awal
    $request->validate([
        'kode_barang' => 'required|unique:barangs,kode_barang',
        'nama_barang' => 'required',
        'harga'       => 'required|numeric',
    ]);

    // Cek apakah ada barang dengan nama DAN harga sama
    $duplicate = Barang::where('nama_barang', $request->nama_barang)
                        ->where('harga', $request->harga)
                        ->first();

    if ($duplicate) {
        return redirect()->back()->with('error', 'Barang sudah ditambahkan!');
    }

    Barang::create($request->all());

    return redirect()->back()->with('success', 'Barang berhasil ditambahkan!');
}



public function update(Request $request, $id)
{
    // Validasi awal
    $request->validate([
        'kode_barang' => 'required|unique:barangs,kode_barang,' . $id,
        'nama_barang' => 'required',
        'harga'       => 'required|numeric',
    ]);

    // Cek duplikasi untuk update (abaikan dirinya sendiri)
    $duplicate = Barang::where('nama_barang', $request->nama_barang)
                        ->where('harga', $request->harga)
                        ->where('id', '!=', $id)
                        ->first();

    if ($duplicate) {
        return redirect()->back()->with('error', 'Barang sudah ditambahkan!');
    }

    $barang = Barang::findOrFail($id);
    $barang->update($request->all());

    return redirect()->back()->with('success', 'Barang berhasil diupdate!');
}


    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->back()->with('success', 'Barang berhasil dihapus!');
    }

    
    public function check(Request $request)
{
    $kode = $request->kode_barang;
    $nama = $request->nama_barang;

    if ($kode) {
        $exists = Barang::where('kode_barang', $kode)->exists();
        return response()->json(['exists' => $exists]);
    }

    if ($nama) {
        $exists = Barang::where('nama_barang', $nama)->exists();
        return response()->json(['exists' => $exists]);
    }

    return response()->json(['exists' => false]);
}


}


