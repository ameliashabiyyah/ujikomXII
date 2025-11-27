<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Jenis;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // Menampilkan semua barang
    public function index()
    {
        // Ambil semua barang beserta relasi jenis
        $barang = Barang::with('jenis')->get();
        return view('home.barang.index', compact('barang'));
    }

    // Form tambah barang
    public function create()
    {
        // Ambil semua jenis untuk dropdown
        $jenis = Jenis::all();
        return view('home.barang.create', compact('jenis'));
    }

    // Menyimpan barang baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'id_jenis'    => 'required|exists:jenis,id',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if($request->hasFile('photo')){
            $data['photo'] = $request->file('photo')->store('barang', 'public');
        }

        Barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    // Form edit barang
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $jenis = Jenis::all(); // untuk dropdown jenis
        return view('home.barang.edit', compact('barang', 'jenis'));
    }

    // Update barang
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'id_jenis'    => 'required|exists:jenis,id',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if($request->hasFile('photo')){
            // Hapus photo lama jika ada
            if($barang->photo && file_exists(storage_path('app/public/' . $barang->photo))){
                unlink(storage_path('app/public/' . $barang->photo));
            }
            $data['photo'] = $request->file('photo')->store('barang', 'public');
        }

        $barang->update($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    // Hapus barang
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        // Hapus photo lama jika ada
        if($barang->photo && file_exists(storage_path('app/public/' . $barang->photo))){
            unlink(storage_path('app/public/' . $barang->photo));
        }

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
