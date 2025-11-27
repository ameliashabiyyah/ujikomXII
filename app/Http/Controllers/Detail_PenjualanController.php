<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Barang;
use App\Models\Detail_Penjualan;
use Illuminate\Http\Request;

class Detail_PenjualanController extends Controller
{
    // ============================
    // INDEX → tampilkan detail
    // ============================
    public function index($id_penjualan)
    {
        $detail_penjualan = Detail_Penjualan::where('id_penjualan', $id_penjualan)->get();

        return view('home.detail_penjualan.index', [
            'detail_penjualan' => $detail_penjualan,
            'id_penjualan' => $id_penjualan
        ]);
    }

    // ============================
    // CREATE → Tambah detail
    // ============================
   public function create($id_penjualan)
{
    $penjualan = Penjualan::findOrFail($id_penjualan);
    $barang    = Barang::orderBy('nama_barang')->get();

    return view('home.detail_penjualan.create', [
        'penjualan' => $penjualan,
        'barang' => $barang,
        'id_penjualan' => $id_penjualan
    ]);
}


    // ============================
    // STORE → Simpan detail
    // ============================
    public function store(Request $request)
{
    $request->validate([
        'id_penjualan' => 'required',
        'id_barang'    => 'required',
        'jumlah'       => 'required|integer|min:1',
    ]);

    $barang = Barang::findOrFail($request->id_barang);

    $harga = $barang->harga;
    $subtotal = $harga * $request->jumlah;

    Detail_Penjualan::create([
        'id_penjualan' => $request->id_penjualan,
        'id_barang'    => $request->id_barang,
        'jumlah'       => $request->jumlah,
        'harga'        => $harga,
        'subtotal'     => $subtotal,
    ]);

    // Update stok
    $barang->stok -= $request->jumlah;
    $barang->save();

    return redirect()->route('detail_penjualan.index', $request->id_penjualan)
                     ->with('success', 'Detail penjualan berhasil ditambahkan!');
}



// public function checkout($id_penjualan)
// {
//     $penjualan = Penjualan::with('detail_penjualan')->findOrFail($id_penjualan);

//     // Hitung total harga barang (subtotal)
//     $total_barang = $penjualan->detail_penjualan->sum('subtotal');

//     return view('home.detail_penjualan.checkout', compact('penjualan', 'total_barang'));
// }



// public function checkoutStore(Request $request, $id)
// {
//     $request->validate([
//         'diskon' => 'nullable|numeric|min:0',
//         'bayar'  => 'required|numeric|min:0',
//     ]);

//     // hitung total dari detail penjualan
//     $total = Detail_Penjualan::where('id_penjualan', $id_penjualan)->sum('subtotal');
//     $diskon = $request->diskon ?? 0;

//     $total_setelah_diskon = $total - ($total * ($diskon / 100));

//     // hitung kembali
//     $kembali = $request->bayar - $total_setelah_diskon;

//     if ($kembali < 0) {
//         return back()->withErrors(['bayar' => 'Uang bayar kurang!']);
//     }

//     // update penjualan
//     $penjualan = Penjualan::findOrFail($id_penjualan);

//     $penjualan->update([
//         'total'   => $total,
//         'diskon'  => $diskon,
//         'bayar'   => $request->bayar,
//         'kembali' => $kembali,
//         'proses'  => 'selesai',
//     ]);

//     return redirect()->route('penjualan.index')
//                      ->with('success', 'Checkout berhasil disimpan!');
// }




    // public function edit($id)
    // {
    //     $detail = Detail_Penjualan::findOrFail($id);
    //     $penjualan = Penjualan::all();
    //     $barang = Barang::all();

    //     return view('detail_penjualan.edit', compact('detail', 'penjualan', 'barang'));
    // }

    // public function update(Request $request, $id)
    // {
    //     $detail = Detail_Penjualan::findOrFail($id);

    //     $validated = $request->validate([
    //         'id_penjualan' => 'required|exists:penjualans,id',
    //         'id_barang'    => 'required|exists:barangs,id',
    //         'jumlah'       => 'required|integer|min:1',
    //     ]);

    //     $barang  = Barang::findOrFail($validated['id_barang']);
    //     $harga   = $barang->harga;
    //     $jumlah  = $validated['jumlah'];
    //     $subtotal = $harga * $jumlah;

    //     $detail->update([
    //         'id_penjualan' => $validated['id_penjualan'],
    //         'id_barang'    => $validated['id_barang'],
    //         'harga'        => $harga,
    //         'jumlah'       => $jumlah,
    //         'subtotal'     => $subtotal,
    //     ]);

    //     return redirect()->route('detail_penjualan.index')
    //                      ->with('success', 'Detail penjualan berhasil diperbarui');
    // }

    // public function destroy($id)
    // {
    //     Detail_Penjualan::findOrFail($id)->delete();

    //     return redirect()->route('detail_penjualan.index')
    //                      ->with('success', 'Detail penjualan berhasil dihapus');
    // }
}
