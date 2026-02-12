@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Dashboard</h2>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total Barang</h5>
                    <h3>{{ $barang }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total Pelanggan</h5>
                    <h3>{{ $pelanggan }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total Penjualan</h5>
                    <h3>{{ $penjualan }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection