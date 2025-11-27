@extends('layouts.master')
@section('content')
<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-package-variant"></i>
            </span>
            Data Barang
        </h3>
    </div>

    <div class="card">
        <div class="card-body">

            {{-- Tombol Tambah Barang --}}
            <a href="{{ route('barang.create') }}" class="btn btn-gradient-primary mb-3">
                <i class="mdi mdi-plus-box"></i> Tambah Barang
            </a>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Jenis</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Photo</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($barang as $b)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $b->nama_barang }}</td>
                                 <td>{{ $b->jenis->nama_jenis ?? 'tv' }}</td>
                                {{-- <td>{{ $b->jenis->nama_jenis ?? '-' }}</td> --}}
                                <td>{{ number_format($b->harga, 0, ',', '.') }}</td>
                                <td>{{ $b->stok }}</td>
                                <td>
                                    @php
                                        $photo = $b->photo ? str_replace('\\', '/', ltrim($b->photo, '/')) : null;
                                    @endphp
                                    @if($photo)
                                        <img src="{{ asset('storage/' . $photo) }}"
                                             alt="{{ $b->nama_barang }}"
                                             width="80"
                                             height="80"
                                             class="img-thumbnail"
                                             style="object-fit: cover;">
                                    @else
                                        <span class="text-muted">Belum ada foto</span>
                                    @endif
                                </td>
                                <td>

                                    <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-sm btn-warning">
                                        <i class="mdi mdi-pencil"></i>
                                    </a>

                                    <form action="{{ route('barang.destroy', $b->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus barang?')">
                                            <i class="mdi mdi-delete"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data barang</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>
@endsection
