@extends('layouts.app')
@section('content')

    <div class="container-fluid px-4">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="col-8">
                    @if (session()->has('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="card shadow-sm">
                        <div class="card-header fw-bold">Data Pelanggan</div></a>
                        <div class="card-body">
                            <div class="d-flex justify-content-end">
                                <a href="/pelanggan/create" class="btn btn-secondary">Tambah</a>
                            </div>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No Pelanggan</th>
                                        <th>Nama Pelanggan</th>
                                        <th>Alamat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pelanggan as $index => $item)
                                        <tr>
                                            <td>{{ $pelanggan->firstItem() + $index }}</td>
                                            <td>{{ $item->nama_pelanggan }}</td>
                                            <td>{{ Str::limit($item->alamat, 50) }}</td>
                                            <td>
                                                <a href="/pelanggan/edit/{{ $item->PelangganID }}"
                                                    class="btn btn-warning">Edit</a>

                                                <form action="/pelanggan/delete/{{ $item->PelangganID }}" method="POST"
                                                    style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">Tidak ada data pelanggan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {{ $pelanggan->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection