<?php

namespace App\Http\Controllers;

use App\Models\jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{

    public function index()
    {
        $jenis = Jenis::all();
        return view('home.jenis.index', compact('jenis'));
    }

    public function create()
    {
        return view('home.jenis.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'id_jenis'     => 'required',
        ]);

        Jenis::create([
            'id_jenis'     => $request->id_jenis,
        ]);

        return redirect()->route('jenis.index')->with('success', 'jenis berhasil ditambahkan!');
    }

    public function edit($id)
{
    $jenis = Jenis::findOrFail($id);
    return view('home.jenis.edit', compact('jenis'));
}


    public function update(Request $request, $id)
{
    $request->validate([
        'id_jenis' => 'required|string|max:255',
    ]);

    $jenis = Jenis::findOrFail($id);
    $jenis->update([
        'id_jenis' => $request->id_jenis
    ]);

    return redirect()->route('jenis.index')->with('success', 'Jenis berhasil diupdate!');
}

}
