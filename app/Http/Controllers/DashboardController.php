<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Barang;
use App\Models\Penjualan;

class DashboardController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::count();
        $barang = Barang::count();
        $penjualan = Penjualan::count();

        return view('dashboard', compact(
            'pelanggan',
            'barang',
            'penjualan'
        ));
    }
}
