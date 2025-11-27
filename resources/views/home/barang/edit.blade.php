@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-pencil"></i>
            </span>
            Edit Barang
        </h3>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" id="nama_barang"
                           class="form-control @error('nama_barang') is-invalid @enderror"
                           value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                    @error('nama_barang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                 {{-- <div class="mb-3">
                    <label for="id_jenis" class="form-label">jenis</label>
                    <select name="id_jenis" id="id_jenis"
                            class="form-control @error('id_jenis') is-invalid @enderror" required>
                        <option value="">-- Pilih jenis --</option>
                        @foreach($jenis as $j)
                            <option value="{{ $j->id }}"
                                {{ old('id_jenis', $barang->id_jenis) == $j->id ? 'selected' : '' }}>
                                {{ $j-> $jenis}}
                            </option>
                        @endforeach
                    </select>
                    @error('id_jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div> --}}

                <div class="mb-3">
                    <label for="id_jenis" class="form-label">Jenis</label>
                    <select name="id_jenis" id="id_jenis" class="form-control @error('id_jenis') is-invalid @enderror" required>
                        <option value="">-- Pilih Jenis --</option>
                        @foreach($jenis as $j)
                            <option value="{{ $j->id }}" {{ (old('id_jenis', $barang->id_jenis) == $j->id) ? 'selected' : '' }}>
                                {{ $j->id_jenis }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" name="harga" id="harga"
                           class="form-control @error('harga') is-invalid @enderror"
                           value="{{ old('harga', $barang->harga) }}" required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" name="stok" id="stok"
                           class="form-control @error('stok') is-invalid @enderror"
                           value="{{ old('stok', $barang->stok) }}" required>
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="photo" class="form-label">Photo</label>
                    <input type="file" name="photo" id="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                    @if($barang->photo)
                        <img src="{{ asset('storage/' . $barang->photo) }}" alt="{{ $barang->nama_barang }}" width="80" height="80" style="object-fit: cover; margin-top:10px;">
                    @endif
                    @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-gradient-primary">Update</button>
                <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>
@endsection
