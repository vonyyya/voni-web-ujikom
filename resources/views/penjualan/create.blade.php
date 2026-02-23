@extends('layouts.app') 
@section('content') 
     
     <div class="container"> 
        <div class="row"> 
            <div class="d-flex justify-content-center"> 
                <div class="col-8"> 
                    <div class="card"> 
                        <div class="card-header">Tambah Penjualan</div> 
                        <div class="card-body"> 
                            <form action="{{ route('penjualan.store') }}" method="POST"> 
                            @csrf 

                                <div class="form-group">
                                 <label for="no_pelanggan">No Pelanggan</label>
                                 <select name="no_pelanggan" class="form-control @error('no_pelanggan') is-invalid @enderror">
                                    <option value="">-- Pilih Pelanggan --</option>
                                    @foreach($pelanggan as $p)
                                      <option value="{{ $p->PelangganID }}" {{ old('no_pelanggan') == $p->PelangganID ? 'selected' : '' }}>
                                        {{ $p->PelangganID }} - {{ $p->NamaPelanggan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('no_pelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                                <div class="form-group"> 
                                    <label for="tanggal_penjualan">Tanggal Penjualan</label>
                                    <input type="date" name="tanggal_penjualan"
                                    class="form-control @error('tanggal_penjualan') is-invalid @enderror"
                                    id="tanggal_penjualan" value="{{ old('tanggal_penjualan', date('Y-m-d')) }}"> 
                                    @error('tanggal_penjualan')
                                        <div class="invalid-feedback"> 
                                            {{ $message }} 
                                        </div> 
                                    @enderror 
                                </div> 

                                <div class="form-group"> 
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div> 
                            </form>
                        </div> 
                    </div> 
                </div> 
            </div> 
        </div> 
     </div> 
@endsection 