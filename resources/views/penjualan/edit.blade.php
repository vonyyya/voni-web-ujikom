@extends('layouts.app')
@section('content')

<div class="container-fluid px-4"> 
    <div class="row justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-header">Edit Penjualan</div>
                <div class="card-body">
@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
                    <form action="{{ route('penjualan.update', $penjualan->PenjualanID) }}" method="POST">
                        @csrf
                        @method('PUT')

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
                                   name="tanggal_penjualan"
                                   class="form-control"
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