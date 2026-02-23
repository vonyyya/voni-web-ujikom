@extends('layouts.app')

@section('content')
<div class="container-fluid px-4"> 

    <div class="card shadow-sm">
        <div class="card-header fw-bold">
            Data Penjualan
        </div>

            <div class="card-body">

            <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('penjualan.create') }}" class="btn btn-secondary btn-sm">
                Tambah
            </a>
        </div>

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
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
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
