@extends('layout.layout') {{-- Pastikan path ke layout Anda benar, e.g., 'layouts.app' atau 'layout.layout' --}}

@section('konten') {{-- Ini adalah nama section yang Anda gunakan di layout Anda --}}

    <div class="card m-2">
        <div class="card-header">
            <h1>Data Pelanggan</h1>
        </div>
        <div class="card-body">
            {{-- Pesan Sukses (jika ada dari redirect) --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Menggunakan route() helper Laravel --}}
            <a href="" class="btn btn-primary my-2">Tambah Data Pelanggan</a>

            <div class="table-responsive">
                <table class="table table-striped table-dark table-hover">
                    <thead>
                        <tr>
                            <th>ID PELANGGAN</th>
                            <th>NAMA PELANGGAN</th>
                            <th>NO. HP</th>
                            <th>ALAMAT</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Menggunakan @forelse untuk mengulang data dari $barang --}}
                        {{-- $barang adalah variabel yang dikirim dari Controller --}}
                        @forelse($pelanggan as $item)
                            <tr>
                                <td>{{ $item->id_pelanggan }}</td> {{-- Sesuaikan dengan nama kolom ID di DB Anda --}}
                                <td>{{ $item->nama_pelanggan }}</td>
                                <td>{{ $item->no_hp }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td>
                                    {{-- Tombol Ubah (Edit) --}}
                                    {{-- Menggunakan route() helper dan mengirim ID barang --}}
                                    <a href="" class="btn btn-warning btn-sm"> Ubah </a>

                                    {{-- Tombol Hapus (Delete) - Menggunakan Form untuk DELETE Request --}}
                                    <form action="" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin Hapus Data {{ $item->nama_pelanggan }}?');">
                                        <button type="submit" class="btn btn-danger btn-sm"> Hapus </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Tidak ada data pelanggan yang tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div> {{-- End table-responsive --}}
        </div>
    </div>
@endsection