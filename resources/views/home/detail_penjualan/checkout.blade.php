@extends('layouts.master')
@section('content')
<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-cart-check"></i>
            </span>
            Checkout Penjualan #{{ $penjualan->id }}
        </h3>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('detail_penjualan.checkout.store', $penjualan->id) }}" method="POST">
                @csrf

                {{-- Total Harga Barang (readonly) --}}
                <div class="form-group mb-3">
                    <label>Total Harga Barang</label>
                    <input type="text" class="form-control" value="Rp{{ number_format($total_barang, 0, ',', '.') }}" readonly>
                </div>

                {{-- Input Diskon --}}
                <div class="form-group mb-3">
                    <label>Diskon (%)</label>
                    <input type="number" name="diskon" class="form-control" value="0" min="0" max="100" id="diskon" oninput="hitungKembalian()">
                </div>

                {{-- Input Bayar --}}
                <div class="form-group mb-3">
                    <label>Bayar</label>
                    <input type="number" name="bayar" class="form-control" required id="bayar" oninput="hitungKembalian()">
                </div>

                {{-- Total Setelah Diskon --}}
                <div class="form-group mb-3">
                    <label>Total Setelah Diskon</label>
                    <input type="text" class="form-control" value="Rp{{ number_format($total_barang, 0, ',', '.') }}" readonly id="total_setelah_diskon">
                </div>

                {{-- Kembalian --}}
                <div class="form-group mb-3">
                    <label>Kembalian</label>
                    <input type="text" class="form-control" value="Rp0" readonly id="kembali">
                </div>

                <button class="btn btn-gradient-primary">Simpan</button>
                <a href="{{ route('penjualan.index') }}" class="btn btn-light">Kembali</a>

            </form>

        </div>
    </div>

</div>

<script>
    // Fungsi untuk menghitung total setelah diskon dan kembalian
    function hitungKembalian() {
        var totalBarang = {{ $total_barang }};
        var diskon = parseFloat(document.getElementById('diskon').value) || 0;
        var bayar = parseFloat(document.getElementById('bayar').value) || 0;

        var totalSetelahDiskon = totalBarang - (totalBarang * (diskon / 100));
        document.getElementById('total_setelah_diskon').value = "Rp" + totalSetelahDiskon.toLocaleString();

        var kembalian = bayar - totalSetelahDiskon;
        if (kembalian < 0) {
            document.getElementById('kembali').value = "Rp0";
        } else {
            document.getElementById('kembali').value = "Rp" + kembalian.toLocaleString();
        }
    }
</script>

@endsection
