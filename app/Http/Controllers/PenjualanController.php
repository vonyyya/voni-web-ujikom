<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Barang;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with('penjualan')->paginate(5);
        return view('penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $barang = Barang::all();
        $pelanggan = Pelanggan::all();
        
        return view('penjualan.create', compact('barang', 'pelanggan'));
    }

public function store(Request $request)
{
    $request->validate([
        'no_pelanggan' => 'required|exists:pelanggan,PelangganID',
        'tanggal_penjualan' => 'required|date',
    ]);

    Penjualan::create([
        'PelangganID' => $request->no_pelanggan,
        'TanggalPenjualan' => $request->tanggal_penjualan,
    ]);

    return redirect()->route('penjualan.create')
        ->with('success', 'Penjualan berhasil disimpan');
}

    public function edit($id)
{
    $penjualan = Penjualan::find($id);
    $listPelanggan = Pelanggan::all(); 
    $listBarang = Barang::all(); 

    return view('penjualan.edit', compact('penjualan', 'listPelanggan', 'listBarang'));
}

    public function update(Request $request, $id)
    {
        $request->validate([
            'no_pelanggan' => 'required|numeric',
            'tanggal_penjualan' => 'required|numeric',
        ]);

        $penjualan = Penjualan::findOrFail($id);
        $penjualan->update([
            'no_pelanggan' => $request->no_pelanggan,
            'tanggal_penjualan' => $request->tanggal_penjualan,
        ]);

        return redirect()->route('penjualan.index')
            ->with('success', 'Penjualan berhasil diupdate');
    }

    public function destroy($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();
        return redirect()->route('penjualan.index')
            ->with('success', 'Penjualan berhasil dihapus');
    }
}