@extends('layouts.app')
@section('content')

<div class="container-fluid px-4"> 
    <div class="row justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-header">Edit Penjualan</div>
                <div class="card-body">

                    <form action="{{ route('penjualan.update', $penjualan->PenjualanID) }}" method="post">
                        @csrf
                        @method()

                        <div class="form-group mb-3">
                            <label>No Pelanggan</label>
                            <input type="number"
                                   name="no_pelanggan"
                                   class="form-control"
                                   value="{{ old('no_pelanggan', $penjualan->no_pelanggan) }}">
                        </div>

                        <div class="form-group mb-3">
                            <label>Tangggal Penjualan</label>
                            <input type="date"
                                   class="form-control"
                                   name="tanggal_penjualan"
                                   value="{{ old('tanggal_penjualan', $penjualan->tanggal_penjualan) }}">
                        </div>


                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection