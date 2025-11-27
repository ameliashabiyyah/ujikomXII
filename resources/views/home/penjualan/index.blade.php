@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-cart-outline"></i>
            </span>
            Data Penjualan
        </h3>
    </div>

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

            {{-- Tombol Tambah Penjualan --}}
            <a href="{{ route('penjualan.create') }}" class="btn btn-gradient-primary mb-3">
                <i class="mdi mdi-cart-plus"></i> Tambah Penjualan
            </a>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kasir</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Diskon</th>
                            <th>Bayar</th>
                            <th>Kembali</th>

                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($penjualan as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $p->user->name ?? '-' }}</td>
                                <td>{{ $p->nama_pelanggan }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d-m-Y') }}</td>
                                <td>{{ number_format($p->total, 0, ',', '.') }}</td>
                                <td>{{ number_format($p->diskon, 0, ',', '.') }}</td>
                                <td>{{ number_format($p->bayar, 0, ',', '.') }}</td>
                                <td>{{ number_format($p->kembali, 0, ',', '.') }}</td>
                                {{-- <td>
                                    @if ($p->status == 'proses')
                                    @else
                                    <span class="badge bg-warning text-dark">Proses</span>
                                     <span class="badge bg-success">Selesai</span>
                                    @endif
                                </td> --}}
                                <td>
                                   @if ($p->status == 'proses')
                                  @else
                                  <a href="{{ route('detail_penjualan.index', $p->id) }}" class="btn btn-success">
                                    <i class="mdi mdi-pencil"></i> lengkapi ransaksi
                                  </a>
                                  {{-- <a href="{{ route('penjualan.cetak_struk', $p->id) }}" class="btn btn-warning">Cetak Struk
                                 </a> --}}
                                @endif

                                </td>


                            </tr>

                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Belum ada data penjualan</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>
@endsection


  {{-- <span class= "budge
                                    @if ($p->status = 'selesai' )bg-warning
                                    @elseif ($p->status = 'proses')bg-succes
                                    @else 'bg-secondary'@endif ">
                                    {{ucfirst($p->proses)}}
                                    </span> --}}
