@extends('layouts.app')

@section('content')
<div class="container-fluid px-4"> 

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Penjualan</h5>
            <a href="{{ route('penjualan.create') }}" class="btn btn-secondary btn-sm">
                Tambah
            </a>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>No Pelanggan</th>
                        <th>Tanggal Penjualan</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penjualan as $item)
                    <tr>
                        <td>{{ $item->no_pelanggan }}</td>
                        <td>{{ $item->tanggal_penjualan }}</td>
                        <td>
                            <a href="{{ route('penjualan.edit', ['id' => $item->PenjualanID]) }}"
                               class="btn btn-warning btn-sm">
                               Edit
                            </a>

                            <form action="{{ route('penjualan.destroy', ['id' => $item->PenjualanID]) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
