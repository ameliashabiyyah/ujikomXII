@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-warning text-white me-2">
                <i class="mdi mdi-cart"></i>
            </span>
            Edit Penjualan
        </h3>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="id_user" class="form-label">Kasir</label>
                    <select name="id_user" id="id_user"
                            class="form-control @error('id_user') is-invalid @enderror" required>
                        <option value="">-- Pilih kasir --</option>
                        @foreach($users as $kasir)
                            <option value="{{ $kasir->id }}"
                                {{ old('id_user', $penjualan->id_user) == $kasir->id ? 'selected' : '' }}>
                                {{ $kasir->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_user')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" id="nama_pelanggan"
                           class="form-control @error('nama_pelanggan') is-invalid @enderror"
                           value="{{ old('nama_pelanggan', $penjualan->nama_pelanggan) }}" required>
                    @error('nama_pelanggan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal"
                           class="form-control @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal', $penjualan->tanggal) }}" required>
                    @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="total" class="form-label">Total</label>
                        <input type="number" name="total" id="total"
                               class="form-control @error('total') is-invalid @enderror"
                               value="{{ old('total', $penjualan->total) }}" min="0" required>
                        @error('total') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="diskon" class="form-label">Diskon</label>
                        <input type="number" name="diskon" id="diskon"
                               class="form-control @error('diskon') is-invalid @enderror"
                               value="{{ old('diskon', $penjualan->diskon) }}" min="0">
                        @error('diskon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="bayar" class="form-label">Bayar</label>
                        <input type="number" name="bayar" id="bayar"
                               class="form-control @error('bayar') is-invalid @enderror"
                               value="{{ old('bayar', $penjualan->bayar) }}" min="0" required>
                        @error('bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="kembali" class="form-label">Kembali</label>
                        <input type="number" name="kembali" id="kembali"
                               class="form-control @error('kembali') is-invalid @enderror"
                               value="{{ old('kembali', $penjualan->kembali) }}" min="0" required>
                        @error('kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="proses" class="form-label">Status Proses</label>
                    <select name="proses" id="proses" class="form-control @error('proses') is-invalid @enderror" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="proses" {{ old('proses', $penjualan->proses) == 'proses' ? 'selected' : '' }}>Proses</option>
                        <option value="selesai" {{ old('proses', $penjualan->proses) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="batal" {{ old('proses', $penjualan->proses) == 'batal' ? 'selected' : '' }}>Batal</option>
                    </select>
                    @error('proses') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-gradient-warning">Perbarui</button>
                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>
@endsection

