@extends('layouts.app')

@section('content')
<div class="container-fluid px-4"> 
    <h2>Edit Barang</h2>

    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
    @csrf
    @method('PUT')


        <div class="mb-3">
            <label>Kode Barang</label>
            <input type="text"
                   name="kode_barang"
                   class="form-control"
                   value="{{ $barang->kode_barang }}">
        </div>

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text"
                   name="nama_barang"
                   class="form-control"
                   value="{{ $barang->nama_barang }}">
        </div>


        <div class="mb-3">
            <label>Harga Barang</label>
            <input type="number"
                   name="harga_barang"
                   class="form-control"
                   value="{{ $barang->harga_barang }}">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection