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

    public function create()
    {
        return view('barang.create');
    }

     public function store(Request $request)
    {
       $request->validate([
        'kode_barang' => 'required',
        'nama_barang' => 'required|string',
        'harga_barang' => 'required|numeric',
    ]);

    Barang::create([
        'kode_barang' => $request->kode_barang,
        'nama_barang' => $request->nama_barang,
        'harga_barang' => $request->harga_barang,
    ]);

    return redirect()->route('barang.index')
        ->with('success', 'Produk berhasil ditambahkan');
}


public function edit($id)
{
    $barang = Barang::findOrFail($id);
    return view('barang.edit', compact('barang'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'kode_barang' => 'required',
        'nama_barang' => 'required|string',
        'harga_barang' => 'required|numeric',
    ]);

    $barang = Barang::findOrFail($id);
    $barang->update($request->all());

    return redirect()->route('barang.index')
        ->with('success', 'Produk berhasil diupdate');
}

public function destroy($id)
{
    Barang::destroy($id);
    return redirect()->route('barang.index');
}

}