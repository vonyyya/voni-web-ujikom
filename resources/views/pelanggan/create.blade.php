@extends('layouts.app')
@section('content')

<div class="container-fluid px-4"> 
    <div class="row justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-header">Tambah Pelanggan</div>

                <div class="card-body">
                    <form action="{{ route('pelanggan.store') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label>No Pelanggan</label>
                            <input type="text" name="no_pelanggan"
                                class="form-control @error('no_pelanggan') is-invalid @enderror"
                                value="{{ old('no_pelanggan') }}">
                        </div>

                        <div class="form-group mb-3">
                            <label>Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan"
                                class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                value="{{ old('nama_pelanggan') }}">
                        </div>

                        <div class="form-group mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat"
                                class="form-control @error('alamat') is-invalid @enderror"
                                rows="2">{{ old('alamat') }}</textarea>

                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
