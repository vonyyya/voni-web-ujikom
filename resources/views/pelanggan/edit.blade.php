@extends('layouts.app')
@section('content')

<div class="container-fluid px-4"> 
    <div class="row justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-header">Edit Pelanggan</div>
                <div class="card-body">

                    <form action="{{ url('pelanggan/update/'.$pelanggan->PelangganID) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label>Nama Pelanggan</label>
                            <input type="text"
                                   class="form-control"
                                   name="nama_pelanggan"
                                   value="{{ old('NamaPelanggan', $pelanggan->nama_pelanggan) }}">
                        </div>

                        <div class="form-group mb-3">
                            <label>No Pelanggan</label>
                            <input type="number"
                                   name="no_pelanggan"
                                   class="form-control"
                                   value="{{ old('no_pelanggan', $pelanggan->no_pelanggan) }}">
                        </div>

                        <div class="form-group mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection