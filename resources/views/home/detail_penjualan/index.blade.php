@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-cart-outline"></i>
            </span>
            Detail Penjualan
        </h3>
    </div>

    <a href="{{ route('detail_penjualan.create', $id_penjualan) }}"
       class="btn btn-gradient-primary mb-3">
        Tambah Detail Penjualan
    </a>

    <div class="card">
        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Penjualan</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($detail_penjualan as $dp)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $dp->id_penjualan }}</td>
                                <td>{{ $dp->barang->nama_barang ?? '-' }}</td>
                                <td>{{ number_format($dp->harga, 0, ',', '.') }}</td>
                                <td>{{ $dp->jumlah }}</td>
                                <td>{{ number_format($dp->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada detail penjualan</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Tombol Checkout --}}
            <a href="{{ route('detail_penjualan.checkout', $id_penjualan) }}" class="btn btn-success mt-3">
                Checkout
            </a>

        </div>
    </div>

</div>
@endsection
