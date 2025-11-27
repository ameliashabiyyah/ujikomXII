<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    /**
     * Tampilkan seluruh data penjualan.
     */
    public function index()
    {
        $penjualan = Penjualan::with('user')->latest()->get();

        return view('home.penjualan.index', compact('penjualan'));
    }

    /**
     * Form tambah penjualan.
     */
    public function create()
    {
        $users = User::orderBy('name')->get();

        return view('home.penjualan.create', compact('users'));
    }

    /**
     * Simpan penjualan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_user'        => 'required|exists:users,id',
            'nama_pelanggan' => 'required|string|max:255',
            'tanggal'        => 'required|date',
            'total'          => 'required|numeric|min:0',
            'diskon'         => 'nullable|numeric|min:0',
            'bayar'          => 'required|numeric|min:0',
            'kembali'        => 'required|numeric|min:0',
            'proses'         => 'required|in:proses,selesai,batal',
        ]);

        $payload = $validated;
        $payload['diskon'] = $validated['diskon'] ?? 0;

        Penjualan::create($payload);

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Penjualan berhasil ditambahkan');
    }

    /**
     * Form edit penjualan.
     */
    public function edit($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $users = User::orderBy('name')->get();

        return view('home.penjualan.edit', compact('penjualan', 'users'));
    }

    /**
     * Perbarui penjualan.
     */
    public function update(Request $request, $id)
    {
        $penjualan = Penjualan::findOrFail($id);

        $validated = $request->validate([
            'id_user'        => 'required|exists:users,id',
            'nama_pelanggan' => 'required|string|max:255',
            'tanggal'        => 'required|date',
            'total'          => 'required|numeric|min:0',
            'diskon'         => 'nullable|numeric|min:0',
            'bayar'          => 'required|numeric|min:0',
            'kembali'        => 'required|numeric|min:0',
            'proses'         => 'required|in:proses,selesai,batal',
        ]);

        $payload = $validated;
        $payload['diskon'] = $validated['diskon'] ?? 0;

        $penjualan->update($payload);

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Penjualan berhasil diperbarui');
    }

    /**
     * Hapus penjualan.
     */
    public function destroy($id)
    {
        Penjualan::findOrFail($id)->delete();

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Penjualan berhasil dihapus');
    }


   public function checkout($id_penjualan)
{
    // Ambil data penjualan beserta detail penjualannya
    $penjualan = Penjualan::with('detail_penjualan')->findOrFail($id_penjualan);

    // Hitung total harga barang dari detail penjualan
    $total_barang = $penjualan->detail_penjualan->sum(function($dp) {
        // Menghitung subtotal berdasarkan harga barang dan jumlah
        return $dp->harga * $dp->jumlah;
    });

    // Pastikan data penjualan dan total_barang dikirim dengan benar
    return view('home.detail_penjualan.checkout', compact('penjualan', 'total_barang'));
}

public function checkoutStore(Request $request, $id_penjualan)
{
    $request->validate([
        'diskon' => 'nullable|numeric|min:0',
        'bayar'  => 'required|numeric|min:0',
    ]);

    // Ambil penjualan dan hitung total harga barang
    $penjualan = Penjualan::findOrFail($id_penjualan);

    // Hitung total harga barang dari detail penjualan
    $total_barang = $penjualan->detail_penjualan->sum(function($dp) {
        return $dp->harga * $dp->jumlah; // Total harga barang yang dihitung dengan harga * jumlah
    });

    // Hitung diskon (jika ada)
    $diskon = $request->diskon ?? 0;
    $total_setelah_diskon = $total_barang - ($total_barang * ($diskon / 100));

    // Hitung kembalian
    $kembali = $request->bayar - $total_setelah_diskon;

    if ($kembali < 0) {
        return back()->withErrors(['bayar' => 'Uang bayar kurang!']);
    }

    // Update penjualan dengan total, diskon, bayar, kembali, dan set status jadi selesai
    $penjualan->update([
        'total'   => $total_barang,
        'diskon'  => $diskon,
        'bayar'   => $request->bayar,
        'kembali' => $kembali,
        'status'  => 'selesai', // Mengubah status jadi selesai
    ]);

    return redirect()->route('penjualan.index')
                     ->with('success', 'Checkout berhasil disimpan!');
}


public function cetakStruk($id_penjualan)
{
    // Ambil penjualan dan detail penjualan
    $penjualan = Penjualan::with('detail_penjualan')->findOrFail($id_penjualan);

    // Hitung total harga barang dari detail penjualan
    $total_barang = $penjualan->detail_penjualan->sum(function($dp) {
        return $dp->harga * $dp->jumlah;
    });

    // Kirim data ke view untuk menampilkan struk
    return view('home.penjualan.cetak_struk', compact('penjualan', 'total_barang'));
}


}

