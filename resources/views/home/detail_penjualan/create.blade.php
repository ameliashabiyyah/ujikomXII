@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <h3>Tambah Detail Penjualan</h3>

    <form action="{{ route('detail_penjualan.store'), $id_penjualan }}" method="POST">
        @csrf

        {{-- pilih penjualan --}}
       {{-- Tampilkan ID Penjualan --}}
                <div class="form-group mb-3">
                    <label>ID Penjualan</label>
                    <input type="text" class="form-control" value="{{ $id_penjualan }}" readonly>
                    <input type="hidden" name="id_penjualan" value="{{ $id_penjualan }}">
                </div>

        {{-- pilih barang --}}
        <div class="form-group mb-3">
            <label>Pilih Barang</label>
            <select name="id_barang" class="form-control" id="barang_select">
                <option value="">-- pilih barang --</option>
                @foreach ($barang as $b)
                    <option value="{{ $b->id }}" data-harga="{{ $b->harga }}">
                        {{ $b->nama_barang }} - Rp{{ number_format($b->harga) }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- jumlah --}}
        <div class="form-group mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" min="1" id="jumlah_input">
        </div>

        {{-- subtotal otomatis --}}
        <div class="form-group mb-3">
            <label>Subtotal</label>
            <input type="text" id="subtotal" class="form-control" readonly>
        </div>

      <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
         <a href="{{ route('detail_penjualan.index',$id_penjualan) }}" class="btn btn-light">Cancel</a>

    </form>

</div>

<script>
document.getElementById('jumlah_input').addEventListener('input', hitungSubtotal);
document.getElementById('barang_select').addEventListener('change', hitungSubtotal);

function hitungSubtotal() {
    let harga = document.querySelector('#barang_select option:checked')?.dataset.harga || 0;
    let jumlah = document.getElementById('jumlah_input').value || 0;
    document.getElementById('subtotal').value = harga * jumlah;
}

document.getElementById('id_barang').addEventListener('change', function() {
    const harga = this.options[this.selectedIndex].dataset.harga;
    document.getElementById('harga').value = harga;
});

</script>

@endsection
