@extends('admin.index')

@section('admin-content')

<div id="content">
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
        </button>

        <h5 class="mb-0">Data Kos Mahasiswa</h5>
    </nav>

    <div class="container-fluid">

        {{-- FORM TAMBAH DATA --}}
        <div class="card shadow mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Tambah Data Kos</h6>
            </div>
            <div class="card-body">
                        <form action="{{ route('kos.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <input type="text" name="nama_kos" class="form-control" placeholder="Nama Kos">
                        </div>
                        <div class="col-md-3 mb-2">
                            <input type="text" name="alamat" class="form-control" placeholder="Alamat">
                        </div>
                        <div class="col-md-3 mb-2">
                            <input type="number" name="harga_per_bulan" class="form-control" placeholder="Harga">
                        </div>
                        <div class="col-md-2 mb-2">
                            <input type="text" name="pemilik" class="form-control" placeholder="Pemilik">
                        </div>
                        <div class="col-md-1 mb-2">
                            <button class="btn btn-primary btn-block">Tambah</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABEL DATA --}}
        <div class="card shadow mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Kos</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Kos</th>
                                <th>Alamat</th>
                                <th>Harga/Bulan</th>
                                <th>Pemilik</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_kos }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td>Rp {{ number_format($item->harga_per_bulan) }}</td>
                                <td>{{ $item->pemilik }}</td>
                                <td>
                                    <form action="{{ route('kos.delete', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection