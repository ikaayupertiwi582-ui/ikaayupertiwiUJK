<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\Http\Request;
class BahanBakuController extends Controller
{
    public function index()
    {
        $data = BahanBaku::all();
        return view('bahan_baku.index', compact('data'));
    }

    public function create()
    {
        return view('bahan_baku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required',
            'kategori'      => 'required',
            'stok'          => 'required|numeric',
            'satuan'        => 'required',
            'harga'         => 'required|numeric',
            'stok_minimum'  => 'required|numeric',
        ]);

        BahanBaku::create($request->all());
        return redirect()->route('bahan-baku.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(BahanBaku $bahanBaku)
    {
        return view('bahan_baku.edit', compact('bahanBaku'));
    }

    public function update(Request $request, BahanBaku $bahanBaku)
    {
        $request->validate([
            'nama'          => 'required',
            'kategori'      => 'required',
            'stok'          => 'required|numeric',
            'satuan'        => 'required',
            'harga'         => 'required|numeric',
            'stok_minimum'  => 'required|numeric',
        ]);

        $bahanBaku->update($request->all());
        return redirect()->route('bahan-baku.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(BahanBaku $bahanBaku)
    {
        $bahanBaku->delete();
        return redirect()->route('bahan-baku.index')->with('success', 'Data berhasil dihapus!');
    }
}